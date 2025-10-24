<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Добавить лида - CRM Leads Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <nav class="navbar">
    <div class="container">
      <div class="nav-container">
        <a href="index.php" class="nav-title">Leads Management</a>
        <div class="nav-links">
          <a href="index.php" class="nav-link active">Добавить лида</a>
          <a href="statuses.php" class="nav-link">Статусы лидов</a>
        </div>
      </div>
    </div>
  </nav>

  <main class="main-content">
    <div class="container">
      <h1 class="page-title">Добавить лида</h1>
      
      <div class="card">
        <form id="leadForm">
          <div class="form-group">
            <label for="firstName">Имя *</label>
            <input type="text" id="firstName" name="firstName" required>
            <div class="error-message"></div>
          </div>

          <div class="form-group">
            <label for="lastName">Фамилия *</label>
            <input type="text" id="lastName" name="lastName" required>
            <div class="error-message"></div>
          </div>

          <div class="form-group">
            <label for="phone">Телефон *</label>
            <input type="tel" id="phone" name="phone" required placeholder="+380 50 506 33 67">
            <div class="error-message"></div>
          </div>

          <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required placeholder="example@email.com">
            <div class="error-message"></div>
          </div>


          <button type="submit" class="btn">
            <span class="btn-text">Отправить</span>
            <span class="btn-loading">Отправка...</span>
          </button>
        </form>
        <div id="msg" class="message"></div>
      </div>
    </div>
  </main>

  <script src="https://unpkg.com/imask"></script>
  <script src="assets/js/validation.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('leadForm');
      const submitBtn = form.querySelector('.btn');

      IMask(document.getElementById('phone'), {
        mask: '+{380} 00 000 00 00'
      });

      form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        FormUtils.showLoading(submitBtn, true);
        FormUtils.showMessage('', 'info');

        try {
          const response = await fetch('api/lead.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
          });
          
          const result = await response.json();
          
          if (result.status || result.ok) {
            FormUtils.showMessage(
              `Лид успешно отправлен! ID: ${result.id || 'N/A'}` + 
              (result.email ? `, Email: ${result.email}` : ''),
              'success'
            );
            form.reset();
          } else {
            FormUtils.showMessage('Error: ' + (result.error), 'error');
          }
        } catch (error) {
          console.error('Error:', error);
          FormUtils.showMessage('Network error: ' + error.message, 'error');
        } finally {
          FormUtils.showLoading(submitBtn, false);
        }
      });
    });
  </script>
</body>
</html>