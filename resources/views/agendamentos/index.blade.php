<!-- <!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Minha Agenda</title>
  <style>
    body { font-family: sans-serif; max-width: 800px;
           margin: 40px auto; padding: 0 16px; }
    table { width:100%; border-collapse:collapse; }
    th, td { padding: 10px 12px; text-align:left;
             border-bottom: 1px solid #eee; }
    th { font-size: 12px; color: #888; }
    .btn { padding: 6px 12px; border-radius: 6px;
           border: 1px solid #ddd; cursor:pointer;
           font-size: 13px; text-decoration: none; }
    .btn-primary { background: #3B8BD4; color:#fff;
                   border-color: #3B8BD4; }
    .badge { padding: 2px 8px; border-radius:12px;
             font-size:11px; font-weight:500; }
    .confirmado { background:#e1f5ee; color:#0f6e56; }
    .cancelado  { background:#fcebeb; color:#a32d2d; }
    .concluido  { background:#f1efe8; color:#5f5e5a; }
  </style>
</head>
<body>
  <div style="display:flex; justify-content:space-between;
              align-items:center; margin-bottom:24px">
    <h1 style="font-size:22px; font-weight:500">
      Minha Agenda
    </h1>
    <a href="{{ route('agendamentos.create') }}"
       class="btn btn-primary">+ Novo agendamento</a>
  </div>

  @if(session('sucesso'))
    <p style="color:green; margin-bottom:16px">
      {{ session('sucesso') }}
    </p>
  @endif

  <table>
    <thead>
      <tr>
        <th>Cliente</th>
        <th>Data</th>
        <th>Hora</th>
        <th>Treino</th>
        <th>Status</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @forelse($agendamentos as $ag)
      <tr>
        <td>{{ $ag->cliente->nome }}</td>
        <td>{{ $ag->data->format('d/m/Y') }}</td>
        <td>{{ $ag->hora }}</td>
        <td>{{ $ag->tipo_treino }}</td>
        <td>
          <span class="badge {{ $ag->status }}">
            {{ ucfirst($ag->status) }}
          </span>
        </td>
        <td>
          <a href="{{ route('agendamentos.edit', $ag) }}"
             class="btn">Editar</a>
          <form method="POST" style="display:inline"
            action="{{ route('agendamentos.destroy', $ag) }}">
            @csrf @method('DELETE')
            <button class="btn" onclick="return confirm(
              'Remover agendamento?')">Remover</button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="6" style="color:#888; padding:24px 12px">
          Nenhum agendamento futuro.
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</body>
</html> -->

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <title>Minha Agenda</title>
  <style>
    /* Estilo geral */
    body {
      font-family: "Segoe UI", Roboto, sans-serif;
      max-width: 900px;
      margin: 40px auto;
      padding: 0 20px;
      color: #333;
      background-image: url(https://img.magnific.com/fotos-premium/uma-academia-com-uma-placa-que-diz-academia-na-parede_1013369-51517.jpg?w=360%20360w,%20https://img.magnific.com/fotos-premium/uma-academia-com-uma-placa-que-diz-academia-na-parede_1013369-51517.jpg?w=740%20740w,%20https://img.magnific.com/fotos-premium/uma-academia-com-uma-placa-que-diz-academia-na-parede_1013369-51517.jpg?w=1060%201060w,%20https://img.magnific.com/fotos-premium/uma-academia-com-uma-placa-que-diz-academia-na-parede_1013369-51517.jpg?w=1480%201480w,%20https://img.magnific.com/fotos-premium/uma-academia-com-uma-placa-que-diz-academia-na-parede_1013369-51517.jpg?w=2000%202000w);
      background-repeat: no-repeat;
      background-size:100%;
    }

    h1 {
      font-size: 26px;
      font-weight: 600;
      margin: 0;
      color: #222;
    }

    /* Cabeçalho */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 28px;
    }

    /* Botões */
    .btn {
      padding: 8px 14px;
      border-radius: 6px;
      border: 1px solid #ddd;
      cursor: pointer;
      font-size: 14px;
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .btn:hover {
      background: #f0f0f0;
    }

    .btn-primary {
      background: #3B8BD4;
      color: #fff;
      border-color: #3B8BD4;
    }

    .btn-primary:hover {
      background: #3276b5;
    }

    /* Tabela */
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 12px 14px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      font-size: 13px;
      color: #666;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    tr:hover td {
      background: #f7f9fc;
    }

    /* Badge de status */
    .badge {
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: 600;
      display: inline-block;
    }

    .confirmado { background:#e1f5ee; color:#0f6e56; }
    .cancelado  { background:#fcebeb; color:#a32d2d; }
    .concluido  { background:#f1efe8; color:#5f5e5a; }

    /* Mensagem de sucesso */
    .sucesso {
      color: #0f6e56;
      background: #e1f5ee;
      padding: 10px 14px;
      border-radius: 6px;
      margin-bottom: 18px;
      font-size: 14px;
    }

    /* Mensagem de vazio */
    .empty {
      color: #888;
      text-align: center;
      padding: 28px 12px;
      font-style: italic;
    }
  </style>
</head>
<body>
  <div class="header">
    <h1>Minha Agenda</h1>
    <a href="{{ route('agendamentos.create') }}" class="btn btn-primary">
      + Novo agendamento
    </a>
  </div>

  @if(session('sucesso'))
    <p class="sucesso">{{ session('sucesso') }}</p>
  @endif

  <table>
    <thead>
      <tr>
        <th>Cliente</th>
        <th>Data</th>
        <th>Hora</th>
        <th>Treino</th>
        <th>Status</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      @forelse($agendamentos as $ag)
      <tr>
        <td>{{ $ag->cliente->nome }}</td>
        <td>{{ $ag->data->format('d/m/Y') }}</td>
        <td>{{ $ag->hora }}</td>
        <td>{{ $ag->tipo_treino }}</td>
        <td>
          <span class="badge {{ $ag->status }}">
            {{ ucfirst($ag->status) }}
          </span>
        </td>
        <td>
          <a href="{{ route('agendamentos.edit', $ag) }}" class="btn">Editar</a>
          <form method="POST" style="display:inline"
            action="{{ route('agendamentos.destroy', $ag) }}">
            @csrf @method('DELETE')
            <button class="btn" onclick="return confirm('Remover agendamento?')">
              Remover
            </button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="6" class="empty">
          Nenhum agendamento futuro.
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>

