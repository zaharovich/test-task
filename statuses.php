<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Статусы лидов - CRM Leads Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <nav class="navbar">
    <div class="container">
      <div class="nav-container">
        <a href="index.php" class="nav-title">CRM Leads Management</a>
        <div class="nav-links">
          <a href="index.php" class="nav-link">Добавить лид</a>
          <a href="statuses.php" class="nav-link active">Статусы лидов</a>
        </div>
      </div>
    </div>
  </nav>

  <main class="main-content">
    <div class="container">
      <h1 class="page-title">Статусы лидов</h1>
      
      <div class="card">
        <h3 style="margin-bottom: 1.5rem; color: #333;">Фильтры</h3>
        <div class="filters">
          <div class="form-group">
            <label for="from">Дата от:</label>
            <input type="datetime-local" id="from" name="date_from">
          </div>
          
          <div class="form-group">
            <label for="to">Дата до:</label>
            <input type="datetime-local" id="to" name="date_to">
          </div>
          
          <div class="form-group">
            <label for="limit">Лимит:</label>
            <select id="limit" name="limit">
              <option value="100">100</option>
              <option value="200">200</option>
              <option value="300">300</option>
              <option value="500">500</option>
            </select>
          </div>
          
          <button id="load" class="btn">
            <span class="btn-text">Загрузить</span>
            <span class="btn-loading">Загрузка...</span>
          </button>
        </div>
      </div>

      <div class="table-container">
        <table id="tbl" class="table" style="display:none;">
          <thead>
            <tr>
              <th>ID</th>
              <th>Email</th>
              <th>Status</th>
              <th>FTD</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
        
        <div id="msg" class="message"></div>
      </div>
    </div>
  </main>

  <script src="assets/js/validation.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const loadBtn = document.getElementById('load');
      const fromInput = document.getElementById('from');
      const toInput = document.getElementById('to');
      const limitSelect = document.getElementById('limit');
      const msg = document.getElementById('msg');
      const tbl = document.getElementById('tbl');

      const now = new Date();
      const thirtyDaysAgo = new Date(now.getTime() - (30 * 24 * 60 * 60 * 1000));
      
      fromInput.value = formatDateTimeLocal(thirtyDaysAgo);
      toInput.value = formatDateTimeLocal(now);

      loadBtn.addEventListener('click', async function() {
        const from = fromInput.value;
        const to = toInput.value;
        const limit = limitSelect.value;


        FormUtils.showLoading(loadBtn, true);
        FormUtils.showMessage('Загрузка данных...', 'info');
        tbl.style.display = 'none';

        try {
          const response = await fetch('api/statuses.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
              date_from: from, 
              date_to: to,
              limit: parseInt(limit),
              page: 0
            })
          });
          
          const result = await response.json();
          
          if (!result.status) {
            throw new Error(result.error);
          }

          // Парсинг
          let data = result.data || [];
          if (typeof data === 'string') {
            try {
              data = JSON.parse(data);
            } catch (e) {
              console.error('Error parsing data:', e);
              data = [];
            }
          }
          
          const tbody = tbl.querySelector('tbody');
          tbody.innerHTML = '';

          if (!Array.isArray(data) || data.length === 0) {
            FormUtils.showMessage('Leads not found for the specified period', 'info');
            return;
          }

          // таблица
          data.forEach(lead => {
            const status = lead.status || 'new';
            const statusText = lead.status || 'Новый';
            const tr = document.createElement('tr');
            tr.innerHTML = `
              <td>${lead.id || 'N/A'}</td>
              <td>${lead.email || 'N/A'}</td>
              <td><span class="status-badge status-${status}">${statusText}</span></td>
              <td>${lead.ftd || '0'}</td>
            `;
            tbody.appendChild(tr);
          });

          tbl.style.display = 'table';
          FormUtils.showMessage(`Загружено ${data.length} лидов`, 'success');
          
        } catch (error) {
          console.error('Ошибка загрузки:', error);
          FormUtils.showMessage('Ошибка: ' + error.message, 'error');
        } finally {
          FormUtils.showLoading(loadBtn, false);
        }
      });

      function formatDateTimeLocal(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        return `${year}-${month}-${day}T${hours}:${minutes}`;
      }
    });
  </script>
</body>
</html>