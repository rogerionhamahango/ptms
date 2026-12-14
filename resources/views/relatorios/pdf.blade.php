
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Relatório Semanal de Escalas</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .cabecalho {
            text-align: center;
            border-bottom: 2px solid #b22222;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .logo {
            width: 75px;
            height: auto;
        }

        h2 {
            margin: 5px 0;
            font-size: 17px;
        }

        h3 {
            margin: 5px 0;
            font-size: 13px;
        }

        .informacao {
            margin: 12px 0;
            text-align: center;
            line-height: 1.7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            border: 1px solid #777;
            padding: 6px 4px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background: #eeeeee;
        }

        .funcionario {
            text-align: left;
            width: 18%;
        }

        .total {
            font-weight: bold;
            background: #eeeeee;
        }

        .resumo {
            margin-top: 12px;
            text-align: right;
            font-size: 12px;
            font-weight: bold;
        }

        .assinaturas {
            margin-top: 45px;
            width: 100%;
        }

        .assinaturas td {
            border: none;
            padding-top: 25px;
        }

        .assinatura-linha {
            border-top: 1px solid #333;
            padding-top: 6px;
        }

        .rodape {
            margin-top: 15px;
            font-size: 8px;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="cabecalho">
        <img src="{{ public_path('ptms_logo.png') }}" class="logo">

        <h2>RELATÓRIO SEMANAL DE ESCALAS</h2>
        <h3>Area de {{ $nomeSector }}</h3>
    </div>

    <div class="informacao">
        <strong>Período:</strong>
        {{ $inicioSemana->format('d/m/Y') }}
        a
        {{ $fimSemana->format('d/m/Y') }}
        <br>

        <strong>Semana:</strong>
        Segunda-feira a Domingo
    </div>

    <table>
        <thead>
            <tr>
                <th class="funcionario">Funcionário</th>

                @for ($i = 0; $i < 7; $i++)
                    <th>
                        {{ $inicioSemana->copy()->addDays($i)->format('d/m') }}
                    </th>
                @endfor

                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($funcionarios as $linha)
                <tr>
                    <td class="funcionario">
                        {{ $linha['funcionario']->name }}
                        {{ $linha['funcionario']->surname }}
                    </td>

                    @for ($i = 0; $i < 7; $i++)
                        @php
                            $dia = $inicioSemana->copy()->addDays($i);

                            $actividadesDoDia = $linha['actividades']
                                ->filter(function ($actividade) use ($dia) {
                                    return \Carbon\Carbon::parse(
                                        $actividade->data
                                    )->isSameDay($dia);
                                });
                        @endphp

                        <td>
                            @forelse ($actividadesDoDia as $actividade)

                                @if ($sector === 'editores')
                                    {{ $actividade->horario->horas ?? 'Horário não definido' }}
                                @else
                                    {{ $actividade->turno }}
                                @endif

                                @if (!$loop->last)
                                    <br>
                                @endif

                            @empty
                                —
                            @endforelse
                        </td>
                    @endfor

                    <td class="total">
                        {{ $linha['total'] }}
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="9">
                        Não existem funcionários registados neste sector.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="resumo">
        Total de actividades do sector: {{ $totalSector }}
    </div>

    <table class="assinaturas">
        <tr>
            <td width="50%">
                <div class="assinatura-linha">
                    Responsável do Sector
                </div>
            </td>

            <td width="50%">
                <div class="assinatura-linha">
                    Direcção
                </div>
            </td>
        </tr>
    </table>

    <div class="rodape">
        Documento gerado em:
        {{ $dataGeracao->format('d/m/Y H:i') }}
    </div>

</body>
</html>
