// Define the supported question types and their display labels.
const types = {
    multiple_choice: 'Multiple choice', checkboxes: 'Checkboxes', dropdown: 'Dropdown',
    short_answer: 'Short answer', paragraph: 'Paragraph', linear_scale: 'Linear scale',
    multiple_choice_grid: 'Multiple-choice grid', checkbox_grid: 'Checkbox grid',
    date: 'Date', time: 'Time',
};

// Determine which option groups apply to a specific question type.
function optionGroups(type) {
    if (['multiple_choice', 'checkboxes', 'dropdown'].includes(type)) return ['options'];
    if (['multiple_choice_grid', 'checkbox_grid'].includes(type)) return ['rows', 'columns'];
    return [];
}

// Generate a unique key for tracking dynamic UI elements.
function key(prefix) {
    return prefix + '_' + Array.from(crypto.getRandomValues(new Uint32Array(2)), n => n.toString(36)).join('_');
}

// Create a list item object for options, rows, or columns.
function listItem(value = '') {
    const label = typeof value === 'object' && value !== null
        ? value.label ?? value.text ?? value.value ?? value.id ?? ''
        : value;
    return { key: key('item'), label: String(label), original: value };
}

// Construct a question object with default values.
function question(source = {}) {
    const items = values => (Array.isArray(values) && values.length ? values : ['']).map(listItem);
    return {
        key: key('editor'), id: source.id ?? key('q'), label: source.label ?? '',
        type: source.type ?? 'multiple_choice', required: Boolean(source.required),
        options: items(source.options), rows: items(source.rows), columns: items(source.columns ?? source.options),
        min: source.min ?? source.scale_min ?? 1, max: source.max ?? source.scale_max ?? 5,
        min_label: source.min_label ?? '', max_label: source.max_label ?? '',
    };
}

// Construct a section object with default values.
function section(source = {}) {
    return {
        key: key('editor'), id: source.id ?? key('sec'), title: source.title ?? source.label ?? '',
        description: source.description ?? '',
        questions: source.questions?.length ? source.questions.map(question) : [question()],
    };
}

// Format a choice item for database storage, preserving original values for existing options.
function storedChoice(item) {
    const label = item.label.trim();
    if (item.original && typeof item.original === 'object') {
        // Preserve the stored value referenced by earlier responses when editing its label.
        const original = item.original;
        const value = original.value ?? original.id ?? original.label ?? original.text ?? label;
        return { ...original, value, label };
    }
    return label;
}

// Format a question object for database storage.
function storedQuestion(q) {
    const data = { id: q.id, type: q.type, label: q.label.trim(), required: q.required };
    for (const group of optionGroups(q.type)) data[group] = q[group].map(storedChoice);
    if (q.type === 'linear_scale') {
        Object.assign(data, {
            min: Math.max(1, Math.trunc(Number(q.min) || 1)),
            max: Math.max(2, Math.trunc(Number(q.max) || 2)),
            min_label: q.min_label,
            max_label: q.max_label,
        });
    }
    return data;
}

// Alpine component for managing the survey builder interface.
function builder() {
    return {
        types, sections: [], error: '', title: '', description: '', groups: optionGroups,
        groupLabels: { options: 'Answer options', rows: 'Grid rows', columns: 'Grid columns' },
        addLabels: { options: 'Add option', rows: 'Add row', columns: 'Add column' },
        init() {
            // Parse the initial schema from the root element and load existing form values.
            const source = JSON.parse(this.$root.dataset.schema);
            this.sections = source?.sections?.length ? source.sections.map(section) : [section()];
            this.title = this.$root.querySelector('[name="title"]')?.value ?? '';
            this.description = this.$root.querySelector('[name="description"]')?.value ?? '';
        },
        questionCount() {
            // Calculate the total number of questions across all sections.
            return this.sections.reduce((total, item) => total + item.questions.length, 0);
        },
        addSection() {
            // Append a new section to the builder.
            this.sections.push(section());
        },
        addQuestion(owner) {
            // Append a new question to the specified section.
            owner.questions.push(question());
        },
        addItem(group) {
            // Append a new item (option, row, or column) to the specified group.
            group.push(listItem());
        },
        chooseAudience(event) {
            // Ensure 'ALL' is mutually exclusive with specific selections.
            const input = event.target;
            if (!input.checked) return;
            for (const sibling of input.closest('fieldset').querySelectorAll('input')) {
                if (sibling !== input && (input.value === 'ALL' || sibling.value === 'ALL')) sibling.checked = false;
            }
        },
        prepare(event) {
            // Validate the form and serialize the schema to a hidden input before submission.
            this.error = '';
            const form = event.currentTarget;
            for (const audience of form.querySelectorAll('[data-audience]')) {
                if (!audience.querySelector(':checked')) {
                    this.error = 'Choose at least one option for ' + audience.querySelector('legend').textContent.toLowerCase() + '.';
                    break;
                }
            }
            for (const group of this.sections) {
                if (!group.title.trim()) this.error = 'Enter a title for every section.';
                for (const q of group.questions) {
                    if (!q.label.trim()) this.error = 'Enter the text for each question.';
                    for (const name of optionGroups(q.type)) {
                        const labels = q[name].map(item => item.label.trim());
                        const values = q[name].map(storedChoice).map(item => String(item?.value ?? item));
                        if (labels.includes('') || new Set(labels).size !== labels.length || new Set(values).size !== values.length) {
                            this.error = 'Use distinct, nonempty choices for “' + q.label + '”.';
                        }
                    }
                }
            }
            if (this.error) {
                event.preventDefault();
                this.$nextTick(() => this.$refs.error.focus());
                return;
            }
            this.$refs.schema.value = JSON.stringify({
                sections: this.sections.map(s => ({
                    id: s.id, title: s.title.trim(), description: s.description, questions: s.questions.map(storedQuestion),
                }))
            });
        },
    };
}

// Alpine component for submitting responses to a survey.
function respond() {
    return {
        error: '',
        prepare(event) {
            // Collect answers from the form and validate required fields before submission.
            const form = event.currentTarget;
            const answers = Object.create(null);
            this.error = '';
            for (const group of form.querySelectorAll('[data-answer-group]')) {
                const controls = Array.from(group.querySelectorAll('[data-answer]'));
                const selected = controls.filter(control => control.matches('[type="radio"],[type="checkbox"]') ? control.checked : control.value.trim() !== '');
                if (group.dataset.required === '1' && !selected.length) {
                    event.preventDefault();
                    this.error = 'Please answer “' + group.dataset.label + '”.';
                    controls[0]?.focus();
                    return;
                }
                if (!selected.length) continue;
                let value = selected[0].value;
                if (controls[0].type === 'checkbox') value = selected.map(control => control.value);
                if (group.dataset.scale === '1') value = Number(value);
                const id = group.dataset.question;
                if (group.hasAttribute('data-grid-row')) {
                    answers[id] ??= Object.create(null);
                    answers[id][group.dataset.gridRow] = value;
                } else {
                    answers[id] = value;
                }
            }
            this.$refs.answers.value = JSON.stringify(answers);
        },
    };
}

// Register both Alpine components with the framework.
export function registerSurveys(Alpine) {
    Alpine.data('surveyBuilder', builder);
    Alpine.data('surveyResponse', respond);
}