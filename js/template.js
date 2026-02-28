(() => {
  document.documentElement.classList.add('js-ready');

  const toggle = document.querySelector('.ns-menu-toggle');
  if (toggle) {
    toggle.addEventListener('click', () => {
      const opened = document.body.classList.toggle('menu-open');
      toggle.setAttribute('aria-expanded', opened ? 'true' : 'false');
    });
  }

  const flowBody = document.getElementById('ns-flow-board');
  const cargoBody = document.getElementById('ns-cargo-board');
  const ticker = document.getElementById('ns-console-ticker');

  if (!flowBody || !cargoBody || !ticker) {
    return;
  }

  const templateBase = document.body.dataset.templateBase || '';

  const parseCsv = (text) => {
    const rows = text.trim().split(/\r?\n/).map((line) => line.split(','));
    const headers = rows.shift() || [];
    return rows.map((cols) => Object.fromEntries(headers.map((h, i) => [h, (cols[i] || '').trim()])));
  };

  const createFlowRow = (item) => {
    const tr = document.createElement('tr');
    const deltaClass = item.delta.startsWith('-') ? 'ns-delta-neg' : 'ns-delta-pos';
    tr.innerHTML = `
      <td>${item.id}</td>
      <td>${item.route}</td>
      <td>${item.status}</td>
      <td>${item.eta_min}m</td>
      <td class="${deltaClass}">${item.delta}</td>
    `;
    return tr;
  };

  const createCargoRow = (item) => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${item.ref}</td>
      <td>${item.cargo}</td>
      <td>${item.priority}</td>
      <td>${item.terminal}</td>
      <td>${item.last_update}</td>
    `;
    return tr;
  };

  const renderTable = (body, items, rowFactory) => {
    body.innerHTML = '';
    items.forEach((it) => body.appendChild(rowFactory(it)));
  };

  const flashRows = (body) => {
    const rows = [...body.querySelectorAll('tr')];
    if (!rows.length) {
      return;
    }

    const i = Math.floor(Math.random() * rows.length);
    rows[i].classList.add('is-flash');
    setTimeout(() => rows[i].classList.remove('is-flash'), 500);
  };

  Promise.all([
    fetch(`${templateBase}/data/fleet.csv`).then((r) => r.text()),
    fetch(`${templateBase}/data/cargo.csv`).then((r) => r.text())
  ])
    .then(([flowCsv, cargoCsv]) => {
      const flowItems = parseCsv(flowCsv);
      const cargoItems = parseCsv(cargoCsv);

      renderTable(flowBody, flowItems, createFlowRow);
      renderTable(cargoBody, cargoItems, createCargoRow);

      let tickerIndex = 0;
      const tickerItems = flowItems.map((item) => `${item.route} • ${item.status} • ETA ${item.eta_min}m • ${item.delta}`);
      if (tickerItems.length) {
        ticker.textContent = tickerItems[0];
        setInterval(() => {
          tickerIndex = (tickerIndex + 1) % tickerItems.length;
          ticker.textContent = tickerItems[tickerIndex];
          flashRows(flowBody);
          flashRows(cargoBody);
        }, 1700);
      }
    })
    .catch(() => {
      ticker.textContent = 'Live board offline: unable to load fleet/cargo CSV.';
    });
})();
