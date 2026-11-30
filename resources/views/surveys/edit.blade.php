<x-app-layout>
    <x-slot name="title">Edit survey</x-slot>
    @include('surveys.builder', ['survey' => $survey])
</x-app-layout>
