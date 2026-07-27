@php use Carbon\Carbon; @endphp
@extends('layouts.base')
@section('title', 'Zeiteingabe/aendern')
@section('container')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 lg:grid-rows-[auto_1fr] gap-8 items-start">

            <x-timeEntry.timeEntryForm
                :workEntry="$workEntry"
                action="Ändern und Speichen"
                :redirected="url()->previous()"/>

            <div class="order-1 lg:order-2">
                <x-timeEntry.timeSummaryCard
                    title="Arbeitszeit"
                    :hours="$workEntry->work_hours"
                    dateLabel="heute erfasst"
                />
            </div>

        </div>
    </div>
@endsection
