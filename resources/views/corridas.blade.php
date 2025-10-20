 <!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resultados da Corrida de 2025 - F1 Championship</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #e10600;
      --primary-dark: #9c0400;
      --dark-bg: #0a0a0f;
      --card-bg: #151520;
      --accent-color: #2a2a35;
      --accent-light: #3a3a45;
      --text-light: #f0f0f0;
      --text-muted: #8a8a8a;
      --gold: #ffd700;
    }
    
    body {
      background-color: var(--dark-bg);
      color: var(--text-light);
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      min-height: 100vh;
      background-image: 
        radial-gradient(circle at 20% 80%, rgba(225, 6, 0, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(0, 100, 200, 0.1) 0%, transparent 50%);
    }

    .container {
      max-width: 1300px;
      margin: 20px auto;
      padding: 15px;
    }

    .header {
      background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
      text-align: center;
      padding: 20px;
      border-radius: 10px 10px 0 0;
      font-size: 24px;
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      box-shadow: 0 4px 15px rgba(225, 6, 0, 0.4);
      font-family: 'Orbitron', sans-serif;
      border-bottom: 3px solid var(--gold);
    }

    .tabela-container {
      background-color: var(--card-bg);
      border-radius: 0 0 10px 10px;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
      border: 1px solid var(--accent-color);
    }

    .table {
      width: 100%;
      border-collapse: collapse;
      margin: 0;
    }

    thead {
      background: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-light) 100%);
    }

    th {
      padding: 15px 10px;
      text-align: center;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--text-light);
      font-weight: 700;
      border-bottom: 2px solid var(--primary-color);
    }

    th:first-child {
      text-align: left;
      padding-left: 20px;
    }

    th:last-child {
      text-align: right;
      padding-right: 20px;
    }

    td {
      padding: 12px 10px;
      font-size: 13px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      text-align: center;
      vertical-align: middle;
    }

    td:first-child {
      text-align: left;
      padding-left: 20px;
    }

    td:last-child {
      text-align: right;
      padding-right: 20px;
    }

    tbody tr {
      transition: all 0.3s ease;
    }

    tbody tr:hover {
      background-color: rgba(255, 255, 255, 0.05);
    }

    .empty-row {
      padding: 30px;
      text-align: center;
      color: var(--text-muted);
      font-style: italic;
    }

    .badge-equipe {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
      color: white;
      padding: 4px 8px;
      border-radius: 8px;
      font-size: 10px;
      font-weight: 600;
      display: inline-block;
      min-width: 60px;
    }

    .podium {
      color: var(--gold);
      font-weight: 700;
    }

    .stats-bar {
      display: flex;
      justify-content: space-between;
      background: linear-gradient(135deg, var(--accent-color), var(--accent-light));
      padding: 12px 20px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 13px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
    }

    .stats-item {
      display: flex;
      align-items: center;
    }

    .stats-item i {
      margin-right: 8px;
      color: var(--gold);
      font-size: 14px;
    }

    .footer {
      text-align: center;
      margin-top: 20px;
      padding: 15px;
      font-size: 11px;
      color: var(--text-muted);
      background: rgba(10, 10, 15, 0.7);
      border-radius: 6px;
    }

    .f1-logo {
      color: var(--primary-color);
      font-weight: 700;
    }

    /* Larguras das colunas otimizadas */
    th:nth-child(1), td:nth-child(1) { width: 22%; }
    th:nth-child(2), td:nth-child(2) { width: 12%; }
    th:nth-child(3), td:nth-child(3) { width: 18%; }
    th:nth-child(4), td:nth-child(4) { width: 15%; }
    th:nth-child(5), td:nth-child(5) { width: 10%; }
    th:nth-child(6), td:nth-child(6) { width: 13%; }

    @media (max-width: 768px) {
      .container {
        padding: 10px;
        margin: 10px auto;
      }
      
      .header {
        font-size: 18px;
        padding: 15px;
      }
      
      th, td {
        padding: 8px 5px;
        font-size: 11px;
      }

      th:first-child, td:first-child {
        padding-left: 10px;
      }

      th:last-child, td:last-child {
        padding-right: 10px;
      }
      
      .stats-bar {
        flex-direction: column;
        gap: 8px;
        padding: 10px 15px;
      }

      .badge-equipe {
        font-size: 9px;
        padding: 3px 6px;
        min-width: 50px;
      }

      th:nth-child(1), td:nth-child(1) { width: 20%; }
      th:nth-child(2), td:nth-child(2) { width: 12%; }
      th:nth-child(3), td:nth-child(3) { width: 18%; }
      th:nth-child(4), td:nth-child(4) { width: 16%; }
      th:nth-child(5), td:nth-child(5) { width: 10%; }
      th:nth-child(6), td:nth-child(6) { width: 14%; }
    }

    @media (max-width: 576px) {
      .header {
        font-size: 16px;
        padding: 12px;
      }

      .table-responsive {
        font-size: 10px;
      }

      th, td {
        padding: 6px 3px;
        font-size: 10px;
      }

      .stats-item {
        font-size: 11px;
      }

      .footer {
        font-size: 10px;
        padding: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <i class="fas fa-flag-checkered me-2"></i>CAMPEONATO F1 2025 - RESULTADOS
    </div>

    <div class="stats-bar">
      <div class="stats-item">
        <i class="fas fa-trophy"></i>
        <span>Total de Corridas: <strong>{{ count($corridas) }}</strong></span>
      </div>
      <div class="stats-item">
        <i class="fas fa-calendar-alt"></i>
        <span>Temporada: <strong>2025</strong></span>
      </div>
      <div class="stats-item">
        <i class="fas fa-flag"></i>
        <span>Última atualização: <strong>{{ now()->format('d/m/Y') }}</strong></span>
      </div>
    </div>

    <div class="tabela-container">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th><i class="fas fa-trophy me-1"></i>Grande Prêmio</th>
              <th><i class="fas fa-calendar me-1"></i>Data</th>
              <th><i class="fas fa-user me-1"></i>Vencedor</th>
              <th><i class="fas fa-users me-1"></i>Equipe</th>
              <th><i class="fas fa-flag me-1"></i>Voltas</th>
              <th><i class="fas fa-stopwatch me-1"></i>Tempo</th>
            </tr>
          </thead>
          <tbody>
            @forelse($corridas as $corrida)
              <tr>
                <td class="podium">{{ $corrida->premio }}</td>
                <td>{{ $corrida->data }}</td>
                <td><strong>{{ $corrida->ganhador }}</strong></td>
                <td><span class="badge-equipe">{{ $corrida->equipe }}</span></td>
                <td>{{ $corrida->voltas }}</td>
                <td>{{ $corrida->tempo }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="empty-row">
                  <i class="fas fa-inbox"></i>
                  Nenhum registro encontrado
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="footer">
      <small><span class="f1-logo">FORMULA 1</span> • Dados atualizados em tempo real • Sistema Oficial de Resultados 2025</small>
    </div>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>