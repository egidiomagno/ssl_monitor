<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SSL Monitor Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

html, body {
  height: 100%;
  width: 100%;
  font-family: Arial, Helvetica, sans-serif;
  background: #f0f2f5;
  color: #1a1f36;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  font-size: 14px;
}

/* Header */
header {
  text-align: center;
  padding: 10px;
  flex: 0 0 auto;
  background: #aa540eff;
  color: #fff;
}
header h1 {
  font-size: 1.8em;
}

/* Cards */
.cards {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin: 10px;
  flex: 0 0 auto;
}
.card {
  flex: 1;
  min-width: 120px;
  background: #fff;
  padding: 10px;
  border-radius: 6px;
  text-align: center;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.card h2 {
  font-size: 1.4em;
  color: #e63946;
  margin-bottom: 4px;
}
.card p {
  font-size: 13px;
  color: #555;
}

/* Main content */
#mainContent {
  flex: 1 1 auto;
  display: flex;
  gap: 10px;
  padding: 10px;
  height: 100%;
}

/* Columns */
.column {
  flex: 1;
  background: #fff;
  border-radius: 6px;
  padding: 10px;
  display: flex;
  flex-direction: column;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  overflow: hidden;
}

/* Alerts */
#alerts {
  flex: 1;
  overflow-y: auto;
  font-size: 13px;
}
.alert {
  padding: 6px;
  border-left: 4px solid #06d6a0;
  margin-bottom: 6px;
  display: flex;
  justify-content: flex-start;
  align-items: center;
}
.alert a {
  text-decoration: none;
  color: #1a1f36;
  font-weight: bold;
}
.alert .progress-bar {
  height: 14px;
  background: #e5e7eb;
  border-radius: 6px;
  overflow: hidden;
  margin-top: 4px;
}
.alert .progress-fill {
  height: 100%;
  text-align: right;
  font-size: 11px;
  padding-right: 4px;
  border-radius: 6px;
  color: #fff;
  font-weight: bold;
}

/* Chart */
#sslChart {
  flex: 1;
}

/* Table */
#sslDetails {
  flex: 1;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  font-size: 13px;
}
#sslDetails table {
  width: 100%;
  border-collapse: collapse;
  display: block;
  height: 100%;
  overflow-y: auto;
}
#sslDetails thead {
  display: table;
  width: 100%;
  table-layout: fixed;
  background: #ff7300ff;
  color: #fff;
}
#sslDetails tbody {
  display: block;
  height: 100%;
  overflow-y: auto;
}
#sslDetails td, #sslDetails th {
  padding: 6px 8px;
  text-align: left;
  border-bottom: 1px solid #ddd;
  word-break: break-word;
}
#sslDetails tr:hover { background: #eaf2ff; }
#sslDetails th { font-size: 13px; }

#sslDetails table {
  width: 100%;
  border-collapse: collapse;
  display: block;
  height: 100%;
  overflow-y: auto;
}
#sslDetails thead {
  display: table;
  width: 100%;
  table-layout: fixed;
  background: #3a4a72;
  color: #fff;
}
#sslDetails tbody {
  display: block;
  height: 100%;
  overflow-y: auto;
}

#sslDetails table {
  width: 100%;
  border-collapse: collapse;
}
#sslDetails thead {
  background: #3a4a72;
  color: #fff;
}
#sslDetails tbody {
  display: block;
  max-height: 400px; /* adjust height */
  overflow-y: auto;
}
#sslDetails thead, #sslDetails tbody tr {
  display: table;
  width: 100%;
  table-layout: fixed;
}

</style>
</head>
<body>
<header>
  <h1>SSL Monitor Dashboard</h1>
</header>

<!-- Cards -->
<div class="cards">
  <div class="card"><h2 id="totalSites">0</h2><p>Total Sites</p></div>
  <div class="card"><h2 id="totalAlerts">0</h2><p>Expiring Soon</p></div>
</div>

<!-- 3 Columns -->
<div id="mainContent">
  <div class="column" id="alerts"></div>
  <div class="column"><canvas id="sslChart"></canvas></div>
  <div class="column" id="sslDetails">
    <table>
      <thead>
        <tr>
          <th>Website</th>
          <th>Expiry Date</th>
          <th>Days Left</th>
          <th>Issuer</th>
          <th>Notify Days</th>
        </tr>
      </thead>
      <tbody id="sslDetailsBody"></tbody>
    </table>
  </div>
</div>

<script>
let sslChart;

function getColor(days) {
  if(days < 20) return '#e63946';
  else if(days <= 60) return '#ffba08';
  else return '#06d6a0';
}

async function poll() {
  try {
    const res = await fetch('../api/alerts.php'); // correct relative path
    const data = await res.json();
    const allSites = data.all || [];

    document.getElementById('totalSites').textContent = allSites.length;
    document.getElementById('totalAlerts').textContent = allSites.filter(s => s.days_left < (s.notify_days || 30)).length;

    // Alerts
    const alertBox = document.getElementById('alerts');
    alertBox.innerHTML = '';
    allSites.sort((a,b)=> (a.days_left||0) - (b.days_left||0)).forEach(s => {
      const daysLeft = s.days_left || 0;
      const notifyDays = s.notify_days || 30;
      const percent = Math.min(100, Math.max(0,(daysLeft/notifyDays)*100));
      const expiry = s.valid_to ? new Date(s.valid_to).toLocaleDateString('en-GB') : 'Unknown';
      const issuer = s.issuer || 'Unknown';

      const div = document.createElement('div');
      div.className = 'alert';
      div.innerHTML = `
        <div style="width:100%;">
          <a href="https://${s.host}" target="_blank">${s.host}</a><br>
          <small>${daysLeft}d / ${notifyDays}d, Expiry: ${expiry}, Issuer: ${issuer}</small>
          <div class="progress-bar">
            <div class="progress-fill" style="width:${percent}%;background:${getColor(daysLeft)}">${daysLeft}d</div>
          </div>
        </div>
      `;
      alertBox.appendChild(div);
    });

    // Chart
    const ctx = document.getElementById('sslChart').getContext('2d');
    const labels = allSites.map(s => s.host);
    const values = allSites.map(s => s.days_left||0);
    const colors = allSites.map(s => getColor(s.days_left||0));
    if(sslChart) sslChart.destroy();
    sslChart = new Chart(ctx,{
      type:'bar',
      data:{ labels, datasets:[{label:'Days to Expiry', data: values, backgroundColor: colors}] },
      options:{ responsive:true, maintainAspectRatio:false, scales:{ y:{ beginAtZero:true } } }
    });

    // Table
    const tbody = document.getElementById('sslDetailsBody');
    tbody.innerHTML='';
    allSites.forEach(s => {
      const expiry = s.valid_to ? new Date(s.valid_to).toLocaleDateString('en-GB') : 'Unknown';
      const issuer = s.issuer || 'Unknown';
      const row = document.createElement('tr');
      row.innerHTML = `
        <td><a href="https://${s.host}" target="_blank">${s.host}</a></td>
        <td>${expiry}</td>
        <td>${s.days_left || 0}</td>
        <td>${issuer}</td>
        <td>${s.notify_days || 30}</td>
      `;
      tbody.appendChild(row);
    });

  } catch(e){ console.error('Error fetching SSL data:', e); }
}

setInterval(poll, 60000);
poll();
</script>
</body>
</html>
