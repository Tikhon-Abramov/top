(function () {
  'use strict';

  const API_URL = './new_commissions_api.php';
  const FILE_DOWNLOAD_URL = './file_manager_api/fm_download_new.php';
  const state = {
    mode: 'old',
    offset: 0,
    limit: 100,
    search: '',
    dates: []
  };

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

  function currentPeriod() {
    const select = $('#quartal_select');
    return select ? select.value : ($('#add_record_period') ? $('#add_record_period').value : '');
  }

  function currentRegion() {
    const selectors = ['#region_select', '#regions_select', '#regionSelector', 'select[name="region"]', 'select[id*="region" i]'];
    for (const selector of selectors) {
      const element = $(selector);
      if (element && element.value) return element.value;
    }
    const hidden = $('#add_record_region');
    return hidden ? hidden.value : '';
  }

  function apiParams(extra = {}) {
    const params = new URLSearchParams(extra);
    const period = currentPeriod();
    const region = currentRegion();
    if (period) params.set('period', period);
    if (region) params.set('region', region);
    return params;
  }

  async function fetchJson(url, options) {
    const response = await fetch(url, options);
    let json;
    try {
      json = await response.json();
    } catch (e) {
      throw new Error('Сервер вернул не JSON. Проверьте PHP-ошибки в ответе.');
    }
    if (!response.ok || json.status === 'error') {
      throw new Error(json.message || 'Ошибка запроса.');
    }
    return json;
  }

  function showError(message) {
    const block = $('#addRecordError');
    if (!block) {
      alert(message);
      return;
    }
    block.textContent = message;
    block.classList.remove('hidden');
  }

  function hideError() {
    const block = $('#addRecordError');
    if (block) block.classList.add('hidden');
  }

  function showSuccess(message) {
    const block = $('#addRecordSuccess');
    if (block) {
      block.textContent = message;
      block.classList.remove('hidden');
      setTimeout(() => block.classList.add('hidden'), 3000);
    }
  }

  function normalizeMoney(value) {
    if (value === null || value === undefined || value === '') return '';
    const number = Number(value);
    if (Number.isNaN(number)) return value;
    return number.toLocaleString('ru-RU', { maximumFractionDigits: 2 });
  }

  function text(value) {
    return value === null || value === undefined || value === '' ? '—' : String(value);
  }

  function boolText(value) {
    if (value === null || value === undefined || value === '') return '—';
    return String(value) === '1' ? 'Да' : 'Нет';
  }

  function escapeHtml(value) {
    return String(value ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function insertModeSwitcher() {
    if ($('#commissionModeSwitcher')) return;

    const searchBlock = $('#searchInput') ? $('#searchInput').closest('.mt-2.mb-4') : null;
    const wrapper = document.createElement('div');
    wrapper.id = 'commissionModeSwitcher';
    wrapper.className = 'mt-2 mb-2 flex justify-center gap-2';
    wrapper.innerHTML = `
      <button type="button" data-commission-mode="old" class="commission-mode-btn bg-blue-600 text-white font-bold py-2 px-5 rounded-full focus:outline-none focus:ring">Старая таблица</button>
      <button type="button" data-commission-mode="new" class="commission-mode-btn bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-5 rounded-full focus:outline-none focus:ring">Новая таблица</button>
    `;

    if (searchBlock && searchBlock.parentNode) {
      searchBlock.parentNode.insertBefore(wrapper, searchBlock.nextSibling);
    } else {
      document.body.insertBefore(wrapper, document.body.firstChild);
    }

    wrapper.addEventListener('click', (event) => {
      const button = event.target.closest('[data-commission-mode]');
      if (!button) return;
      setMode(button.dataset.commissionMode);
    });
  }

  function updateSwitcherButtons() {
    $$('.commission-mode-btn').forEach((button) => {
      const active = button.dataset.commissionMode === state.mode;
      button.className = active
        ? 'commission-mode-btn bg-blue-600 text-white font-bold py-2 px-5 rounded-full focus:outline-none focus:ring'
        : 'commission-mode-btn bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-5 rounded-full focus:outline-none focus:ring';
    });
  }

  async function setMode(mode) {
    if (mode === state.mode) return;
    if (mode === 'old') {
      location.reload();
      return;
    }

    state.mode = 'new';
    state.offset = 0;
    state.search = '';
    updateSwitcherButtons();
    toggleNewControls();
    await loadPeriodDates();
    await loadNewTable(true);
  }

  function toggleNewControls() {
    const addButton = $('#openAddRecordModal');
    if (addButton) addButton.style.display = state.mode === 'new' ? '' : 'none';

    const moreButton = $('#moreFilter');
    if (moreButton) moreButton.classList.toggle('hidden', state.mode !== 'new');

    const searchTable = $('#table-search');
    if (searchTable) searchTable.classList.add('hidden');

    const table = $('#table');
    if (table) table.classList.remove('hidden');
  }

  function updateHiddenFormControls() {
    const periodInput = $('#add_record_period');
    const regionInput = $('#add_record_region');
    if (periodInput) periodInput.value = currentPeriod();
    if (regionInput) regionInput.value = currentRegion();
  }

  async function loadPeriodDates() {
    const json = await fetchJson(`${API_URL}?${apiParams({ task: 'period_dates' }).toString()}`);
    state.dates = json.data || [];
    renderSaldoRows();
    updateSaldoHeaders();
  }

  function updateSaldoHeaders() {
    for (let i = 1; i <= 7; i++) {
      const header = $(`#sum${i}`) || $(`#sum_${i}`) || (i === 7 ? $('#sum_7') : null);
      if (!header) continue;
      header.textContent = state.dates[i - 1]
        ? `Совокупная задолженность на ${formatDate(state.dates[i - 1])} (тыс. руб.)`
        : 'Совокупная задолженность на дату (тыс. руб.)';
    }
  }

  function formatDate(date) {
    if (!date) return '';
    const parts = String(date).split('-');
    return parts.length === 3 ? `${parts[2]}.${parts[1]}.${parts[0]}` : date;
  }

  function renderSaldoRows(data = {}) {
    const container = $('#addSaldoRows');
    if (!container) return;

    const dates = state.dates.length ? state.dates : new Array(7).fill('');
    container.innerHTML = dates.slice(0, 7).map((date, index) => {
      const n = index + 1;
      const saldoValue = data[`saldo_${n}`] ?? '';
      const knsumValue = data[`knsum_${n}`] ?? '';
      const rowDate = data[`sum_date_${n}`] ?? date;
      return `
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
          <div>
            <label class="block text-sm text-gray-600 mb-1">Дата ${n}</label>
            <input name="sum_date[]" type="date" value="${escapeHtml(rowDate || '')}" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
          </div>
          <div>
            <label class="block text-sm text-gray-600 mb-1">Совокупная задолженность, тыс. руб.</label>
            <input name="saldo[]" type="number" step="0.01" value="${escapeHtml(saldoValue || '')}" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
          </div>
          <div>
            <label class="block text-sm text-gray-600 mb-1">Задолженность перед регионом, тыс. руб.</label>
            <input name="knsum[]" type="number" step="0.01" value="${escapeHtml(knsumValue || '')}" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">
          </div>
        </div>
      `;
    }).join('');

    const hint = $('#addSaldoDatesHint');
    if (hint && state.dates.length) {
      hint.textContent = state.dates.map(formatDate).join(', ');
    }
  }

  async function loadNewTable(reset = false) {
    if (reset) state.offset = 0;
    const params = apiParams({
      task: 'table',
      offset: String(state.offset),
      limit: String(state.limit),
      search: state.search
    });
    const json = await fetchJson(`${API_URL}?${params.toString()}`);
    renderTable(json.data || [], !reset);
    state.offset += (json.data || []).length;

    const moreButton = $('#moreFilter');
    if (moreButton) {
      moreButton.classList.toggle('hidden', (json.data || []).length < state.limit);
    }
  }

  function renderTable(rows, append) {
    const tbody = $('#table tbody');
    if (!tbody) return;
    if (!append) tbody.innerHTML = '';

    if (!append && rows.length === 0) {
      tbody.innerHTML = '<tr><td colspan="14" class="border border-gray-200 p-4 text-center text-gray-500">В новой таблице нет записей по выбранным условиям.</td></tr>';
      return;
    }

    const start = append ? tbody.querySelectorAll('tr').length : 0;
    rows.forEach((row, index) => {
      const tr = document.createElement('tr');
      tr.className = 'hover:bg-gray-50 dark:hover:bg-gray-700';
      const saldos = [];
      for (let i = 1; i <= 7; i++) {
        saldos.push(`<td class="border border-gray-200 dark:border-gray-700 p-2 text-right">${escapeHtml(normalizeMoney(row[`saldo_${i}`]))}</td>`);
      }
      tr.innerHTML = `
        <td class="border border-gray-200 dark:border-gray-700 p-2 text-center">${start + index + 1}</td>
        <td class="border border-gray-200 dark:border-gray-700 p-2 text-center"><button type="button" class="new-commission-edit text-blue-600 underline" data-inn="${escapeHtml(row.inn)}">${escapeHtml(row.inn)}</button></td>
        <td class="border border-gray-200 dark:border-gray-700 p-2">${escapeHtml(row.name || '')}</td>
        <td class="border border-gray-200 dark:border-gray-700 p-2 text-center" style="display:none;">${escapeHtml(row.kno || '')}</td>
        ${saldos.join('')}
        <td class="border border-gray-200 dark:border-gray-700 p-2">${escapeHtml(text(row.com_events))}</td>
        <td class="border border-gray-200 dark:border-gray-700 p-2">${escapeHtml(text(row.events))}</td>
        <td class="border border-gray-200 dark:border-gray-700 p-2 text-center">${Number(row.file_count || 0) > 0 ? '📎' : ''}</td>
      `;
      tbody.appendChild(tr);
    });
  }

  function setField(form, name, value) {
    const elements = Array.from(form.elements).filter((element) => element.name === name);
    if (!elements.length) return;

    elements.forEach((element) => {
      if (element.type === 'checkbox') {
        element.checked = String(value) === '1' || value === true;
      } else {
        element.value = value ?? '';
      }
    });
  }

  function injectProtocolFileBlock() {
    const form = $('#addRecordForm');
    if (!form || $('#newProtocolFileBlock')) return;

    const footer = $('#saveAddRecordButton') ? $('#saveAddRecordButton').closest('.flex.justify-end') : null;
    const block = document.createElement('div');
    block.id = 'newProtocolFileBlock';
    block.className = 'border-t pt-4 dark:border-gray-700';
    block.innerHTML = `
      <h4 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-400">Файл протокола</h4>
      <input id="newProtocolFile" name="protocol_file" type="file" accept="application/pdf,.pdf" class="block w-full text-sm text-gray-700 dark:text-gray-300">
      <p class="text-xs text-gray-500 mt-2">PDF до 10 МБ. В новой таблице файл сохраняется в new_files и не смешивается со старым архивом файлов.</p>
      <div id="newProtocolFiles" class="mt-3 space-y-2 text-sm"></div>
    `;

    if (footer && footer.parentNode) {
      footer.parentNode.insertBefore(block, footer);
    } else {
      form.appendChild(block);
    }
  }

  function renderFiles(files = []) {
    const container = $('#newProtocolFiles');
    if (!container) return;
    if (!files.length) {
      container.innerHTML = '<p class="text-gray-500">Загруженных протоколов нет.</p>';
      return;
    }
    container.innerHTML = files.map((file) => `
      <div class="flex items-center justify-between gap-3 border border-gray-200 rounded-md p-2">
        <a class="text-blue-600 underline" href="${FILE_DOWNLOAD_URL}?id=${encodeURIComponent(file.id)}" target="_blank">${escapeHtml(file.original_filename)}</a>
        <span class="text-gray-500">${escapeHtml(file.uploaded_at || '')}</span>
      </div>
    `).join('');
  }

  function prepareFormForCreate() {
    const form = $('#addRecordForm');
    if (!form) return;
    form.reset();
    form.dataset.mode = 'create';
    form.dataset.originalInn = '';
    updateHiddenFormControls();
    renderSaldoRows();
    renderFiles([]);
    hideError();
    const title = $('#addRecordModal h3');
    if (title) title.textContent = 'Добавление записи в новую таблицу';
    const saveText = $('#saveAddRecordText');
    if (saveText) saveText.textContent = 'Сохранить запись';
  }

  async function prepareFormForEdit(inn) {
    const form = $('#addRecordForm');
    if (!form) return;
    form.reset();
    hideError();
    const params = apiParams({ task: 'getinfo', inn });
    const json = await fetchJson(`${API_URL}?${params.toString()}`);
    const data = json.data;
    form.dataset.mode = 'update';
    form.dataset.originalInn = data.inn || inn;
    updateHiddenFormControls();

    ['name', 'inn', 'kno', 'oktmo', 'address', 'okved', 'avr_headcnt_2024', 'avr_headcnt', 'avr_headcnt_prev_year', 'avr_headcnt_prev_prev_year', 'revenue_current_2024', 'revenue', 'revenue_prev_year', 'revenue_prev_prev_year'].forEach((name) => setField(form, name, data[name]));

    const property = data.property || {};
    setField(form, 'count_transport', property.count_transport);
    setField(form, 'count_ground', property.count_ground);
    setField(form, 'count_nedvizh', property.count_nedvizh);

    const employees = data.employees_summary || {};
    setField(form, 'workers_count', employees.workers_count ?? data.workersWithDebt);
    setField(form, 'workers_debt', employees.workers_debt ?? data.total_emp_saldo);

    const measureInfo = data.measure_info || {};
    ['is_requirement', 'is_result_46', 'resolution_47_count', 'resolution_47_debt', 'zvsp_count', 'zvsp_debt'].forEach((name) => setField(form, name, measureInfo[name]));

    setField(form, 'commissonValue', data.com_events);
    setField(form, 'commissionResult', data.events);
    setField(form, 'interactionDate', data.com_date);
    setField(form, 'measures', data.measures);
    setField(form, 'administration', data.administration);
    setField(form, 'commissionComment', data.comment);

    renderSaldoRows(data);
    renderFiles(data.files || []);

    const title = $('#addRecordModal h3');
    if (title) title.textContent = `Редактирование записи ${data.inn || inn}`;
    const saveText = $('#saveAddRecordText');
    if (saveText) saveText.textContent = 'Сохранить изменения';
  }

  function openModal() {
    const modal = $('#addRecordModal');
    if (!modal) return;

    if (window.HSOverlay && typeof window.HSOverlay.open === 'function') {
      window.HSOverlay.open(modal);
      return;
    }

    modal.classList.remove('hidden');
    modal.classList.add('open', 'hs-overlay-open');
    const inner = modal.firstElementChild;
    if (inner) {
      inner.style.opacity = '1';
      inner.style.marginTop = '1.75rem';
    }
  }

  function closeModal() {
    const modal = $('#addRecordModal');
    if (!modal) return;

    if (window.HSOverlay && typeof window.HSOverlay.close === 'function') {
      window.HSOverlay.close(modal);
      return;
    }

    modal.classList.add('hidden');
    modal.classList.remove('open', 'hs-overlay-open');
  }

  async function saveForm(event) {
    if (state.mode !== 'new') return;
    event.preventDefault();
    hideError();

    const form = $('#addRecordForm');
    const button = $('#saveAddRecordButton');
    const spinner = $('#saveAddRecordSpinner');
    if (!form) return;

    updateHiddenFormControls();
    const formData = new FormData(form);
    formData.set('task', form.dataset.mode === 'update' ? 'update' : 'create');
    formData.set('period', currentPeriod());
    if (currentRegion()) formData.set('region', currentRegion());
    if (form.dataset.originalInn) formData.set('original_inn', form.dataset.originalInn);

    if (button) button.disabled = true;
    if (spinner) spinner.classList.remove('hidden');

    try {
      const json = await fetchJson(API_URL, { method: 'POST', body: formData });
      showSuccess(json.message || 'Запись сохранена.');
      closeModal();
      await loadNewTable(true);
    } catch (error) {
      showError(error.message);
    } finally {
      if (button) button.disabled = false;
      if (spinner) spinner.classList.add('hidden');
    }
  }

  function interceptExistingControls() {
    const addButton = $('#openAddRecordModal');
    if (addButton) {
      addButton.addEventListener('click', async (event) => {
        if (state.mode !== 'new') return;
        event.preventDefault();
        event.stopPropagation();
        try {
          await loadPeriodDates();
          prepareFormForCreate();
          openModal();
        } catch (error) {
          showError(error.message);
        }
      }, true);
    }

    const form = $('#addRecordForm');
    if (form) {
      form.addEventListener('submit', saveForm, true);
    }

    $$('.add-record-close').forEach((button) => {
      button.addEventListener('click', (event) => {
        if (state.mode !== 'new') return;
        event.preventDefault();
        closeModal();
      }, true);
    });

    const table = $('#table');
    if (table) {
      table.addEventListener('click', async (event) => {
        const button = event.target.closest('.new-commission-edit');
        if (!button || state.mode !== 'new') return;
        event.preventDefault();
        try {
          await loadPeriodDates();
          await prepareFormForEdit(button.dataset.inn);
          openModal();
        } catch (error) {
          alert(error.message);
        }
      });
    }

    const searchButton = $('#searchButton');
    if (searchButton) {
      searchButton.addEventListener('click', async (event) => {
        if (state.mode !== 'new') return;
        event.preventDefault();
        event.stopPropagation();
        state.search = $('#searchInput') ? $('#searchInput').value.trim() : '';
        await loadNewTable(true);
        const reset = $('#resetButton');
        if (reset) reset.style.display = state.search ? '' : 'none';
      }, true);
    }

    const searchInput = $('#searchInput');
    if (searchInput) {
      searchInput.addEventListener('keydown', async (event) => {
        if (state.mode !== 'new' || event.key !== 'Enter') return;
        event.preventDefault();
        state.search = searchInput.value.trim();
        await loadNewTable(true);
      }, true);
    }

    const resetButton = $('#resetButton');
    if (resetButton) {
      resetButton.addEventListener('click', async (event) => {
        if (state.mode !== 'new') return;
        event.preventDefault();
        event.stopPropagation();
        state.search = '';
        if ($('#searchInput')) $('#searchInput').value = '';
        resetButton.style.display = 'none';
        await loadNewTable(true);
      }, true);
    }

    const moreButton = $('#moreFilter');
    if (moreButton) {
      moreButton.addEventListener('click', async (event) => {
        if (state.mode !== 'new') return;
        event.preventDefault();
        event.stopPropagation();
        await loadNewTable(false);
      }, true);
    }

    const periodSelect = $('#quartal_select');
    if (periodSelect) {
      periodSelect.addEventListener('change', async () => {
        if (state.mode !== 'new') return;
        state.offset = 0;
        await loadPeriodDates();
        await loadNewTable(true);
      });
    }
  }

  function init() {
    if (!$('#table') || !$('#addRecordForm')) return;
    insertModeSwitcher();
    injectProtocolFileBlock();
    interceptExistingControls();
    updateSwitcherButtons();
    toggleNewControls();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
