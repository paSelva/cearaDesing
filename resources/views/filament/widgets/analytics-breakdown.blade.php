{{-- Estilos inline: o CSS do Filament não inclui utilitários do site. --}}
<x-filament-widgets::widget>
    <div style="display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit, minmax(min(100%, 22rem), 1fr));">
        @foreach ($tables as [$title, $headers, $rows])
            <x-filament::section :heading="$title">
                @if ($rows === [])
                    <p style="opacity: .7; font-size: .875rem;">Ainda sem dados.</p>
                @else
                    <table style="width: 100%; font-size: .875rem; border-collapse: collapse;">
                        <thead>
                            <tr>
                                @foreach ($headers as $i => $header)
                                    <th scope="col" style="padding: .4rem 0; font-weight: 600; text-align: {{ $i === 0 ? 'left' : 'right' }}; border-bottom: 1px solid rgb(128 128 128 / .25); {{ $i === 0 ? '' : 'padding-left: 1rem; white-space: nowrap;' }}">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr>
                                    @foreach ($row as $i => $cell)
                                        <td style="padding: .4rem 0; text-align: {{ $i === 0 ? 'left' : 'right' }}; border-bottom: 1px solid rgb(128 128 128 / .12); {{ $i === 0 ? '' : 'font-variant-numeric: tabular-nums; padding-left: 1rem;' }}">{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </x-filament::section>
        @endforeach
    </div>
</x-filament-widgets::widget>
