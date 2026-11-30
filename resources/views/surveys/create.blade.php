<x-app-layout>
    <x-slot name="title">Create survey</x-slot>
    @include('surveys.builder', ['survey' => null])
</x-app-layout>
