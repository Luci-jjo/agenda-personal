<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <title>Novo Agendamento</title>
  
</head>
<body>
  <h1 style="font-size: 20px; font-weight: 500; margin-bottom: 8px;">Novo agendamento</h1>
  <a href="{{ route('agendamentos.index') }}" style="font-size: 13px; color: #888;">← Voltar</a>

  <form method="POST" action="{{ route('agendamentos.store') }}" style="margin-top: 24px;">
    @csrf

    <label>Cliente</label>
    <select name="cliente_id" required>
      <option value="">Selecione...</option>
      @foreach($clientes as $cliente)
        <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
      @endforeach
    </select>
    @error('cliente_id') <span class="erro">{{ $message }}</span> @enderror

    <label>Data</label>
    <input type="date" name="data" required min="{{ date('Y-m-d') }}">
    @error('data') <span class="erro">{{ $message }}</span> @enderror

    <label>Hora</label>
    <input type="time" name="hora" required>
    @error('hora') <span class="erro">{{ $message }}</span> @enderror

    <label>Tipo de treino</label>
    <select name="tipo_treino">
      <option>Musculação</option>
      <option>Funcional</option>
      <option>Cardio</option>
      <option>Alongamento</option>
    </select>

    <label>Observações</label>
    <textarea name="observacoes" rows="3"></textarea>

    <div style="margin-top: 24px; display: flex; gap: 8px;">
      <button type="submit" class="btn btn-primary">Salvar agendamento</button>
      <a href="{{ route('agendamentos.index') }}" class="btn">Cancelar</a>
    </div>
  </form>
</body>
</html>