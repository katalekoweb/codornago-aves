<x-filament-widgets::widget>
    <x-filament::section heading="Resumo por Período (Entradas vs. Saídas)" compact>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-white/10 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        <th class="py-2 pr-3 font-medium">Período</th>
                        <th class="py-2 px-3 font-medium text-right">Entradas</th>
                        <th class="py-2 px-3 font-medium text-right">Saídas</th>
                        <th class="py-2 pl-3 font-medium text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                    @foreach ($this->getPeriodsData() as $row)
                        <tr class="hover:bg-gray-50/70 dark:hover:bg-white/5 transition">
                            <td class="py-2 pr-3 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                                {{ $row['label'] }}
                            </td>
                            <td class="py-2 px-3 text-right font-medium text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                                {{ $row['income'] }}
                            </td>
                            <td class="py-2 px-3 text-right font-medium text-rose-600 dark:text-rose-400 whitespace-nowrap">
                                {{ $row['expense'] }}
                            </td>
                            <td @class([
                                'py-2 pl-3 text-right font-semibold whitespace-nowrap',
                                'text-blue-600 dark:text-blue-400' => $row['is_positive'],
                                'text-amber-600 dark:text-amber-400' => ! $row['is_positive'],
                            ])>
                                {{ $row['balance'] }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
