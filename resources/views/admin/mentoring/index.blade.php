@extends('layouts.admin')

@section('title', 'Sesi Mentoring')
@section('page-title', 'Sesi mentoring')
@section('breadcrumb', 'Business Development & Innovation')

@section('content')
    <x-filter-tabs :options="\App\Models\MentoringSession::STATUS_LABELS" :counts="$counts" class="w-fit max-w-full" />

    <div class="card mt-6 overflow-hidden">
        @if ($sessions->isEmpty())
            <x-empty-state icon="chat" title="Belum ada sesi mentoring" description="Permintaan dari member akan muncul di sini." />
        @else
            <ul class="divide-y divide-navy-100">
                @foreach ($sessions as $session)
                    <li>
                        <a href="{{ route('admin.mentoring.show', $session) }}" class="flex flex-wrap items-center gap-4 px-6 py-4 transition hover:bg-cream-50">
                            <x-network-avatar :profile="$session->mentor" size="h-11 w-11 text-xs" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-navy-900">{{ $session->topic }}</p>
                                <p class="text-xs text-navy-400">{{ $session->user->name }} → {{ $session->mentor->name }} · {{ $session->formatLabel() }} · {{ $session->session_code }}</p>
                            </div>
                            <div class="text-right text-xs text-navy-500">
                                @if ($session->scheduled_at)
                                    <p class="font-semibold text-navy-800">{{ $session->scheduled_at->locale('id')->isoFormat('ddd, D MMM · HH:mm') }}</p>
                                @elseif ($session->preferred_date)
                                    <p>Ingin: {{ $session->preferred_date->locale('id')->isoFormat('D MMM Y') }}</p>
                                @endif
                                <p>{{ $session->created_at->locale('id')->diffForHumans() }}</p>
                            </div>
                            <span class="{{ $session->statusBadge() }}">{{ $session->statusLabel() }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <div class="mt-6">{{ $sessions->links() }}</div>
@endsection
