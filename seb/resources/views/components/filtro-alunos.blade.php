@props([
    'action',
    'inicio' => null,
    'fim' => null,
    'ordem' => null,
    'ordenar' => null,
    'turma' => null,
])

@php
    $parametrosLimpeza = array_filter([
        'ordem' => $ordem,
        'ordenar' => $ordenar,
        'turma_id' => $turma,
    ]);
    $linkLimpar = $parametrosLimpeza
        ? $action.'?'.http_build_query($parametrosLimpeza)
        : $action;
@endphp
 
<form id="form-periodo-alunos" method="GET" action="{{ $action }}" class="w-full sm:w-80">
    <div class="flex items-center rounded-md bg-[#3D2F2F] text-white">
        <svg xmlns="http://www.w3.org/2000/svg" class="ml-3 h-5 w-5 shrink-0 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
 
        <input type="text" id="periodo-alunos" readonly
            placeholder="Filtrar por período"
            aria-label="Filtrar alunos por período de empréstimo"
            class="w-full cursor-pointer border-0 bg-transparent px-3 py-2.5 text-sm text-white placeholder:text-white/60 focus:outline-none focus:ring-0">
 
        <input type="hidden" name="data_inicio" id="periodo-alunos-inicio" value="{{ $inicio }}">
        <input type="hidden" name="data_fim" id="periodo-alunos-fim" value="{{ $fim }}">
 
        @if ($ordem)
            <input type="hidden" name="ordem" value="{{ $ordem }}">
        @endif
 
        @if ($ordenar)
            <input type="hidden" name="ordenar" value="{{ $ordenar }}">
        @endif

        @if ($turma)
            <input type="hidden" name="turma_id" value="{{ $turma }}">
        @endif
 
        @if ($inicio || $fim)
            <a href="{{ $linkLimpar }}"
                class="mr-2 shrink-0 rounded p-1 text-white/70 hover:bg-white/10 hover:text-white"
                title="Limpar período" aria-label="Limpar período">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        @endif
    </div>
</form>
 
@once
    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <style>
            .flatpickr-calendar {
                border-radius: 8px;
                box-shadow: 0 12px 24px rgba(0, 0, 0, .18);
            }
 
            .flatpickr-day.selected,
            .flatpickr-day.startRange,
            .flatpickr-day.endRange,
            .flatpickr-day.selected.inRange,
            .flatpickr-day.startRange.inRange,
            .flatpickr-day.endRange.inRange {
                background: #3D2F2F;
                border-color: #3D2F2F;
            }
 
            .flatpickr-day.inRange {
                background: #e6eaf0;
                border-color: #e6eaf0;
                box-shadow: -5px 0 0 #e6eaf0, 5px 0 0 #e6eaf0;
            }
 
            .flatpickr-day.today {
                border-color: #3D2F2F;
            }
 
            .flatpickr-day.today:hover {
                background: #3D2F2F;
                border-color: #3D2F2F;
                color: #fff;
            }
 
            .dark .flatpickr-calendar {
                background: #3a3d41;
                box-shadow: 0 12px 24px rgba(0, 0, 0, .45);
            }
 
            .dark .flatpickr-months .flatpickr-month,
            .dark .flatpickr-current-month .flatpickr-monthDropdown-months,
            .dark .flatpickr-current-month input.cur-year,
            .dark .flatpickr-weekdays,
            .dark span.flatpickr-weekday,
            .dark .flatpickr-day {
                color: #e5e7eb;
                fill: #e5e7eb;
            }
 
            .dark .flatpickr-day:hover {
                background: #52565b;
                border-color: #52565b;
            }
 
            .dark .flatpickr-day.prevMonthDay,
            .dark .flatpickr-day.nextMonthDay {
                color: #8b9096;
            }
 
            .dark .flatpickr-day.inRange {
                background: #52565b;
                border-color: #52565b;
                box-shadow: -5px 0 0 #52565b, 5px 0 0 #52565b;
            }
        </style>
    @endpush
 
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/pt.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const campo = document.getElementById('periodo-alunos');
 
                if (! campo || typeof flatpickr === 'undefined') {
                    return;
                }
 
                const formulario = document.getElementById('form-periodo-alunos');
                const inicio = document.getElementById('periodo-alunos-inicio');
                const fim = document.getElementById('periodo-alunos-fim');
 
                const paraISO = (data) => {
                    const mes = String(data.getMonth() + 1).padStart(2, '0');
                    const dia = String(data.getDate()).padStart(2, '0');
 
                    return `${data.getFullYear()}-${mes}-${dia}`;
                };
 
                const datasIniciais = [inicio.value, fim.value]
                    .filter(Boolean)
                    .map((valor) => new Date(`${valor}T00:00:00`));
 
                flatpickr(campo, {
                    mode: 'range',
                    dateFormat: 'd/m/Y',
                    rangeSeparator: ' até ',
                    locale: 'pt',
                    disableMobile: true,
                    defaultDate: datasIniciais.length ? datasIniciais : null,
                    onChange: function (datas) {
                        if (datas.length !== 2) {
                            return;
                        }
 
                        inicio.value = paraISO(datas[0]);
                        fim.value = paraISO(datas[1]);
                        formulario.submit();
                    },
                });
            });
        </script>
    @endpush
@endonce
 