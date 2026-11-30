@extends('layouts.app')

@section('title', "Solicitudes de ingreso — La Crèche D'Ilarraza")

@section('content')
    <x-dashboard-layout title="Solicitudes de ingreso" active="requests">
        <section class="rounded-2xl bg-white p-5 sm:p-6" aria-labelledby="requests-title">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 id="requests-title" class="text-lg font-bold tracking-tight">Solicitudes pendientes</h2>
                    <p class="mt-1 text-xs text-muted"><span id="requests-heading-count">3</span> solicitudes esperan revisión</p>
                </div>
                <span class="rounded-full bg-[#fff1d9] px-3 py-1.5 text-[10px] font-semibold text-[#9a6a18]">Pendientes</span>
            </div>

            <div class="mt-4 space-y-3">
                <article data-request-row class="rounded-xl border border-ink/5 p-3">
                    <div class="flex items-start gap-3">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-[#ffedcf] text-[10px] font-bold text-[#86612d]">ML</span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xs font-semibold">María Fernanda López</p>
                                <span data-request-status class="rounded-full bg-[#fff1d9] px-2 py-1 text-[9px] font-semibold text-[#9a6a18]">Pendiente</span>
                            </div>
                            <dl class="mt-2 grid gap-x-4 gap-y-1 text-[10px] text-muted sm:grid-cols-2">
                                <div><dt class="inline font-semibold text-ink">Cédula: </dt><dd class="inline">V-12.345.678</dd></div>
                                <div><dt class="inline font-semibold text-ink">Teléfono: </dt><dd class="inline">+58 412 555 0101</dd></div>
                                <div class="sm:col-span-2"><dt class="inline font-semibold text-ink">Correo: </dt><dd class="inline">maria.lopez@example.com</dd></div>
                            </dl>
                            <div class="mt-2 flex items-center gap-2" data-request-actions>
                                <button type="button" data-request-action="approve" class="text-[10px] font-semibold text-[#5b7d2c] hover:underline">Aprobar</button>
                                <span class="text-ink/15">·</span>
                                <button type="button" data-request-action="reject" class="text-[10px] font-semibold text-[#b95549] hover:underline">Rechazar</button>
                            </div>
                        </div>
                    </div>
                </article>

                <article data-request-row class="rounded-xl border border-ink/5 p-3">
                    <div class="flex items-start gap-3">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-[#e4efff] text-[10px] font-bold text-[#526c9b]">DP</span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xs font-semibold">Diego Alejandro Pérez</p>
                                <span data-request-status class="rounded-full bg-[#fff1d9] px-2 py-1 text-[9px] font-semibold text-[#9a6a18]">Pendiente</span>
                            </div>
                            <dl class="mt-2 grid gap-x-4 gap-y-1 text-[10px] text-muted sm:grid-cols-2">
                                <div><dt class="inline font-semibold text-ink">Cédula: </dt><dd class="inline">V-20.456.789</dd></div>
                                <div><dt class="inline font-semibold text-ink">Teléfono: </dt><dd class="inline">+58 414 555 0102</dd></div>
                                <div class="sm:col-span-2"><dt class="inline font-semibold text-ink">Correo: </dt><dd class="inline">diego.perez@example.com</dd></div>
                            </dl>
                            <div class="mt-2 flex items-center gap-2" data-request-actions>
                                <button type="button" data-request-action="approve" class="text-[10px] font-semibold text-[#5b7d2c] hover:underline">Aprobar</button>
                                <span class="text-ink/15">·</span>
                                <button type="button" data-request-action="reject" class="text-[10px] font-semibold text-[#b95549] hover:underline">Rechazar</button>
                            </div>
                        </div>
                    </div>
                </article>

                <article data-request-row class="rounded-xl border border-ink/5 p-3">
                    <div class="flex items-start gap-3">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-[#eaf4ca] text-[10px] font-bold text-[#687b38]">SR</span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xs font-semibold">Sofía Valentina Rojas</p>
                                <span data-request-status class="rounded-full bg-[#fff1d9] px-2 py-1 text-[9px] font-semibold text-[#9a6a18]">Pendiente</span>
                            </div>
                            <dl class="mt-2 grid gap-x-4 gap-y-1 text-[10px] text-muted sm:grid-cols-2">
                                <div><dt class="inline font-semibold text-ink">Cédula: </dt><dd class="inline">V-18.765.432</dd></div>
                                <div><dt class="inline font-semibold text-ink">Teléfono: </dt><dd class="inline">+58 424 555 0103</dd></div>
                                <div class="sm:col-span-2"><dt class="inline font-semibold text-ink">Correo: </dt><dd class="inline">sofia.rojas@example.com</dd></div>
                            </dl>
                            <div class="mt-2 flex items-center gap-2" data-request-actions>
                                <button type="button" data-request-action="approve" class="text-[10px] font-semibold text-[#5b7d2c] hover:underline">Aprobar</button>
                                <span class="text-ink/15">·</span>
                                <button type="button" data-request-action="reject" class="text-[10px] font-semibold text-[#b95549] hover:underline">Rechazar</button>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
            <p class="mt-3 min-h-4 text-[10px] text-muted" role="status" aria-live="polite" data-dashboard-notice>Solicitudes de ejemplo. Aprobar o rechazar solo cambia esta vista; no se guarda ni se envía ningún correo.</p>
        </section>
    </x-dashboard-layout>
@endsection
