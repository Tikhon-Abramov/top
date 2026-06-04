(function () {
  'use strict';

  var API_URL = './new_commissions_api.php';
  var FILE_DOWNLOAD_URL = './file_manager_api/fm_download_new.php';
  var state = {
    mode: 'old',
    offset: 0,
    limit: 100,
    search: '',
    dates: []
  };

  function $(selector, root) {
    return (root || document).querySelector(selector);
  }

  function $$(selector, root) {
    return Array.prototype.slice.call((root || document).querySelectorAll(selector));
  }

  function stopEvent(event) {
    if (!event) return;
    event.preventDefault();
    event.stopPropagation();
    if (typeof event.stopImmediatePropagation === 'function') {
      event.stopImmediatePropagation();
    }
  }

  function cleanSelectValue(value, placeholder) {
    value = value === null || value === undefined ? '' : String(value).trim();
    if (!value || value === placeholder || value === 'null' || value === 'undefined') return '';
    return value;
  }

  function currentPeriod() {
    var select = $('#quartal_select');
    if (select) return cleanSelectValue(select.value, 'Выбор квартала');
    var hidden = $('#add_record_period');
    return hidden ? cleanSelectValue(hidden.value, 'Выбор квартала') : '';
  }

  function currentRegion() {
    var element = $('#regions_select') || $('#region_select') || $('#regionSelector');
    if (element && cleanSelectValue(element.value, 'Выбор региона')) {
      return cleanSelectValue(element.value, 'Выбор региона');
    }

    var selects = $$('select');
    for (var i = 0; i < selects.length; i++) {
      var id = (selects[i].id || '').toLowerCase();
      var name = (selects[i].name || '').toLowerCase();
      if ((id.indexOf('region') !== -1 || name.indexOf('region') !== -1) && cleanSelectValue(selects[i].value, 'Выбор региона')) {
        return cleanSelectValue(selects[i].value, 'Выбор региона');
      }
    }

    var hidden = $('#add_record_region');
    return hidden ? cleanSelectValue(hidden.value, 'Выбор региона') : '';
  }

  function currentUserKey() {
    var input = $('#addRecordForm input[name="user"]') || $('#user');
    return input ? input.value : '';
  }

  function apiParams(extra) {
    var params = new URLSearchParams(extra || {});
    var period = currentPeriod();
    var region = currentRegion();
    var user = currentUserKey();
    if (period) params.set('period', period);
    if (region) params.set('region', region);
    if (user) params.set('user', user);
    return params;
  }

  function fetchJson(url, options) {
    return fetch(url, options).then(function (response) {
      return response.text().then(function (text) {
        var json;
        try {
          json = JSON.parse(text);
        } catch (e) {
          throw new Error('Сервер вернул не JSON. Проверьте PHP-ошибки в ответе. Ответ: ' + text.slice(0, 250));
        }
        if (!response.ok || json.status === 'error' || json.success === false) {
          throw new Error(json.message || 'Ошибка запроса.');
        }
        return json;
      });
    });
  }

  function showError(message) {
    var block = $('#addRecordError');
    if (!block) {
      alert(message);
      return;
    }
    block.textContent = message;
    block.classList.remove('hidden');
  }

  function showPageError(message) {
    var tbody = $('#table tbody');
    if (tbody && state.mode === 'new') {
      tbody.innerHTML = '<tr><td colspan="14" class="border border-gray-200 p-4 text-center text-red-700">' + escapeHtml(message) + '</td></tr>';
      return;
    }
    alert(message);
  }

  function hideError() {
    var block = $('#addRecordError');
    if (block) block.classList.add('hidden');
  }

  function showSuccess(message) {
    var block = $('#addRecordSuccess');
    if (block) {
      block.textContent = message;
      block.classList.remove('hidden');
      setTimeout(function () { block.classList.add('hidden'); }, 3000);
    }
  }

  function normalizeMoney(value) {
    if (value === null || value === undefined || value === '') return '';
    var number = Number(value);
    if (Number.isNaN(number)) return value;
    return number.toLocaleString('ru-RU', { maximumFractionDigits: 2 });
  }

  function text(value) {
    return value === null || value === undefined || value === '' ? '—' : String(value);
  }

  function escapeHtml(value) {
    return String(value === null || value === undefined ? '' : value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function formatDate(date) {
    if (!date) return '';
    var parts = String(date).split('-');
    return parts.length === 3 ? parts[2] + '.' + parts[1] + '.' + parts[0] : date;
  }

  function buttonClass(active) {
    return active
      ? 'commission-mode-btn bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-full focus:outline-none focus:ring focus:border-blue-300'
      : 'commission-mode-btn bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded-full focus:outline-none focus:ring focus:border-blue-300';
  }

  function insertModeSwitcher() {
    if ($('#commissionModeSwitcher')) return;

    var searchBlock = $('#searchInput') ? $('#searchInput').closest('.mt-2.mb-4') : null;
    var wrapper = document.createElement('div');
    wrapper.id = 'commissionModeSwitcher';
    wrapper.className = 'mt-2 mb-4 flex justify-center';
    wrapper.innerHTML = '' +
      '<div class="inline-flex space-x-2">' +
        '<button type="button" data-commission-mode="old" class="' + buttonClass(true) + '">Старая таблица</button>' +
        '<button type="button" data-commission-mode="new" class="' + buttonClass(false) + '">Новая таблица</button>' +
      '</div>';

    if (searchBlock && searchBlock.parentNode) {
      searchBlock.parentNode.insertBefore(wrapper, searchBlock.nextSibling);
    } else {
      document.body.insertBefore(wrapper, document.body.firstChild);
    }

    wrapper.addEventListener('click', function (event) {
      var button = event.target.closest('[data-commission-mode]');
      if (!button) return;
      stopEvent(event);
      setMode(button.getAttribute('data-commission-mode'));
    }, true);
  }

  function updateSwitcherButtons() {
    $$('.commission-mode-btn').forEach(function (button) {
      button.className = button.getAttribute('data-commission-mode') === state.mode ? buttonClass(true) : buttonClass(false);
    });
  }

  function clearTableWithMessage(message, error) {
    var tbody = $('#table tbody');
    if (!tbody) return;
    tbody.innerHTML = '<tr><td colspan="14" class="border border-gray-200 p-4 text-center ' + (error ? 'text-red-700' : 'text-gray-500') + '">' + escapeHtml(message) + '</td></tr>';
  }

  function setMode(mode) {
    if (mode === state.mode) return;
    if (mode === 'old') {
      window.location.reload();
      return;
    }

    state.mode = 'new';
    state.offset = 0;
    state.search = '';
    updateSwitcherButtons();
    toggleNewControls();
    clearTableWithMessage('Загружается новая таблица...');

    loadPeriodDates()
      .then(function () { return loadNewTable(true); })
      .catch(function (error) { showPageError(error.message); });
  }

  function toggleNewControls() {
    var addButton = $('#openAddRecordModal');
    if (addButton) {
      addButton.removeAttribute('style');
      addButton.style.display = state.mode === 'new' ? '' : 'none';
    }

    var moreButton = $('#moreFilter');
    if (moreButton) moreButton.classList.toggle('hidden', state.mode !== 'new');

    var searchTable = $('#table-search');
    if (searchTable) searchTable.classList.add('hidden');

    var table = $('#table');
    if (table) table.classList.remove('hidden');
  }

  function updateHiddenFormControls() {
    var periodInput = $('#add_record_period');
    var regionInput = $('#add_record_region');
    if (periodInput) periodInput.value = currentPeriod();
    if (regionInput) regionInput.value = currentRegion();
  }

  function loadPeriodDates() {
    return fetchJson(API_URL + '?' + apiParams({ task: 'period_dates' }).toString()).then(function (json) {
      state.dates = json.data || [];
      renderSaldoRows();
      updateSaldoHeaders();
    });
  }

  function updateSaldoHeaders() {
    for (var i = 1; i <= 7; i++) {
      var headers = [];
      var first = $('#sum' + i);
      var second = $('#sum_' + i);
      if (first) headers.push(first);
      if (second && second !== first) headers.push(second);
      headers.forEach(function (header) {
        header.textContent = state.dates[i - 1]
          ? 'Совокупная задолженность на ' + formatDate(state.dates[i - 1]) + ' (тыс. руб.)'
          : 'Совокупная задолженность на дату (тыс. руб.)';
      });
    }
  }

  function renderSaldoRows(data) {
    data = data || {};
    var container = $('#addSaldoRows');
    if (!container) return;

    var dates = state.dates.length ? state.dates : ['', '', '', '', '', '', ''];
    container.innerHTML = dates.slice(0, 7).map(function (date, index) {
      var n = index + 1;
      var saldoValue = data['saldo_' + n] || '';
      var knsumValue = data['knsum_' + n] || '';
      var rowDate = data['sum_date_' + n] || date || '';
      return '' +
        '<div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">' +
          '<div>' +
            '<label class="block text-sm text-gray-600 mb-1">Дата ' + n + '</label>' +
            '<input name="saldo_date[]" type="date" value="' + escapeHtml(rowDate) + '" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">' +
          '</div>' +
          '<div>' +
            '<label class="block text-sm text-gray-600 mb-1">Совокупная задолженность, тыс. руб.</label>' +
            '<input name="saldo_value[]" type="number" step="0.01" value="' + escapeHtml(saldoValue) + '" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">' +
          '</div>' +
          '<div>' +
            '<label class="block text-sm text-gray-600 mb-1">Задолженность перед регионом, тыс. руб.</label>' +
            '<input name="knsum_value[]" type="number" step="0.01" value="' + escapeHtml(knsumValue) + '" class="block w-full py-2 px-3 border-gray-300 rounded-md shadow-sm dark:bg-gray-800 dark:border-gray-700 dark:text-white">' +
          '</div>' +
        '</div>';
    }).join('');

    var hint = $('#addSaldoDatesHint');
    if (hint && state.dates.length) {
      hint.textContent = state.dates.map(formatDate).join(', ');
    }
  }

  function loadNewTable(reset) {
    if (reset) state.offset = 0;
    var params = apiParams({
      task: 'table',
      offset: String(state.offset),
      limit: String(state.limit),
      search: state.search
    });
    return fetchJson(API_URL + '?' + params.toString()).then(function (json) {
      var rows = json.data || [];
      renderTable(rows, !reset);
      state.offset += rows.length;

      var moreButton = $('#moreFilter');
      if (moreButton) moreButton.classList.toggle('hidden', rows.length < state.limit);
    });
  }

  function renderTable(rows, append) {
    var tbody = $('#table tbody');
    if (!tbody) return;
    if (!append) tbody.innerHTML = '';

    if (!append && rows.length === 0) {
      clearTableWithMessage('В новой таблице нет записей по выбранным условиям. Нажмите «Добавить запись», чтобы создать первую строку.');
      return;
    }

    var start = append ? tbody.querySelectorAll('tr').length : 0;
    rows.forEach(function (row, index) {
      var tr = document.createElement('tr');
      tr.className = 'hover:bg-gray-50 dark:hover:bg-gray-700';
      var saldos = [];
      for (var i = 1; i <= 7; i++) {
        saldos.push('<td class="border border-gray-200 dark:border-gray-700 p-2 text-right">' + escapeHtml(normalizeMoney(row['saldo_' + i])) + '</td>');
      }
      tr.innerHTML = '' +
        '<td class="border border-gray-200 dark:border-gray-700 p-2 text-center">' + (start + index + 1) + '</td>' +
        '<td class="border border-gray-200 dark:border-gray-700 p-2 text-center"><button type="button" class="new-commission-edit text-blue-600 underline" data-inn="' + escapeHtml(row.inn) + '">' + escapeHtml(row.inn) + '</button></td>' +
        '<td class="border border-gray-200 dark:border-gray-700 p-2">' + escapeHtml(row.name || '') + '</td>' +
        '<td class="border border-gray-200 dark:border-gray-700 p-2 text-center" style="display:none;">' + escapeHtml(row.kno || '') + '</td>' +
        saldos.join('') +
        '<td class="border border-gray-200 dark:border-gray-700 p-2">' + escapeHtml(text(row.com_events)) + '</td>' +
        '<td class="border border-gray-200 dark:border-gray-700 p-2">' + escapeHtml(text(row.events)) + '</td>' +
        '<td class="border border-gray-200 dark:border-gray-700 p-2 text-center">' + (Number(row.file_count || 0) > 0 ? '📎' : '') + '</td>';
      tbody.appendChild(tr);
    });
  }

  function setField(form, name, value) {
    var elements = Array.prototype.slice.call(form.elements).filter(function (element) { return element.name === name; });
    if (!elements.length) return;

    elements.forEach(function (element) {
      if (element.type === 'checkbox') {
        element.checked = String(value) === '1' || value === true;
      } else {
        element.value = value === null || value === undefined ? '' : value;
      }
    });
  }

  function injectProtocolFileBlock() {
    var form = $('#addRecordForm');
    if (!form || $('#newProtocolFileBlock')) return;

    var footer = $('#saveAddRecordButton') ? $('#saveAddRecordButton').closest('.flex.justify-end') : null;
    var block = document.createElement('div');
    block.id = 'newProtocolFileBlock';
    block.className = 'border-t pt-4 dark:border-gray-700';
    block.innerHTML = '' +
      '<h4 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-400">Файл протокола</h4>' +
      '<input id="newProtocolFile" name="protocol_file" type="file" accept="application/pdf,.pdf" class="block w-full text-sm text-gray-700 dark:text-gray-300">' +
      '<p class="text-xs text-gray-500 mt-2">PDF до 10 МБ. Файл новой таблицы сохраняется отдельно от старых протоколов.</p>' +
      '<div id="newProtocolFiles" class="mt-3 space-y-2 text-sm"></div>';

    if (footer && footer.parentNode) {
      footer.parentNode.insertBefore(block, footer);
    } else {
      form.appendChild(block);
    }
  }

  function injectFormHint() {
    if ($('#newAddRecordHint')) return;
    var success = $('#addRecordSuccess');
    if (!success || !success.parentNode) return;
    var hint = document.createElement('div');
    hint.id = 'newAddRecordHint';
    hint.className = 'bg-gray-100 border border-gray-200 text-gray-800 text-sm rounded-md p-3';
    hint.textContent = 'Новая таблица: запись создаётся и редактируется полностью здесь. Старые импортированные записи в эту таблицу не попадают.';
    success.parentNode.insertBefore(hint, success.nextSibling);
  }

  function renderFiles(files) {
    files = files || [];
    var container = $('#newProtocolFiles');
    if (!container) return;
    if (!files.length) {
      container.innerHTML = '<p class="text-gray-500">Загруженных протоколов нет.</p>';
      return;
    }
    container.innerHTML = files.map(function (file) {
      return '' +
        '<div class="flex items-center justify-between space-x-2 border border-gray-200 rounded-md p-2">' +
          '<a class="text-blue-600 underline" href="' + FILE_DOWNLOAD_URL + '?id=' + encodeURIComponent(file.id) + '" target="_blank">' + escapeHtml(file.original_filename) + '</a>' +
          '<span class="text-gray-500">' + escapeHtml(file.uploaded_at || '') + '</span>' +
        '</div>';
    }).join('');
  }

  function prepareFormForCreate() {
    var form = $('#addRecordForm');
    if (!form) return;
    form.reset();
    form.dataset.mode = 'create';
    form.dataset.originalInn = '';
    updateHiddenFormControls();
    renderSaldoRows();
    renderFiles([]);
    hideError();
    var title = $('#addRecordModal h3');
    if (title) title.textContent = 'Добавление записи в новую таблицу';
    var saveText = $('#saveAddRecordText');
    if (saveText) saveText.textContent = 'Сохранить запись';
  }

  function prepareFormForEdit(inn) {
    var form = $('#addRecordForm');
    if (!form) return Promise.resolve();
    form.reset();
    hideError();
    var params = apiParams({ task: 'getinfo', inn: inn });
    return fetchJson(API_URL + '?' + params.toString()).then(function (json) {
      var data = json.data;
      form.dataset.mode = 'update';
      form.dataset.originalInn = data.inn || inn;
      updateHiddenFormControls();

      ['name', 'inn', 'kno', 'oktmo', 'address', 'okved', 'avr_headcnt_2024', 'avr_headcnt', 'avr_headcnt_prev_year', 'avr_headcnt_prev_prev_year', 'revenue_current_2024', 'revenue', 'revenue_prev_year', 'revenue_prev_prev_year'].forEach(function (name) {
        setField(form, name, data[name]);
      });

      var property = data.property || {};
      setField(form, 'count_transport', property.count_transport);
      setField(form, 'count_ground', property.count_ground);
      setField(form, 'count_nedvizh', property.count_nedvizh);

      var employees = data.employees_summary || {};
      setField(form, 'workers_count', employees.workers_count !== undefined ? employees.workers_count : data.workersWithDebt);
      setField(form, 'workers_debt', employees.workers_debt !== undefined ? employees.workers_debt : data.total_emp_saldo);

      var measureInfo = data.measure_info || {};
      ['is_requirement', 'is_result_46', 'resolution_47_count', 'resolution_47_debt', 'zvsp_count', 'zvsp_debt'].forEach(function (name) {
        setField(form, name, measureInfo[name]);
      });

      setField(form, 'commissonValue', data.com_events);
      setField(form, 'commissionResult', data.events);
      setField(form, 'interactionDate', data.com_date);
      setField(form, 'measures', data.measures);
      setField(form, 'administration', data.administration);
      setField(form, 'commissionComment', data.comment);

      renderSaldoRows(data);
      renderFiles(data.files || []);

      var title = $('#addRecordModal h3');
      if (title) title.textContent = 'Редактирование записи ' + (data.inn || inn);
      var saveText = $('#saveAddRecordText');
      if (saveText) saveText.textContent = 'Сохранить изменения';
    });
  }

  function openModal() {
    var modal = $('#addRecordModal');
    if (!modal) return;

    if (window.HSOverlay && typeof window.HSOverlay.open === 'function') {
      window.HSOverlay.open(modal);
      return;
    }

    modal.classList.remove('hidden');
    modal.classList.add('open', 'hs-overlay-open');
    var inner = modal.firstElementChild;
    if (inner) {
      inner.style.opacity = '1';
      inner.style.marginTop = '1.75rem';
    }
  }

  function closeModal() {
    var modal = $('#addRecordModal');
    if (!modal) return;

    if (window.HSOverlay && typeof window.HSOverlay.close === 'function') {
      window.HSOverlay.close(modal);
      return;
    }

    modal.classList.add('hidden');
    modal.classList.remove('open', 'hs-overlay-open');
  }

  function saveForm(event) {
    if (state.mode !== 'new') return;
    stopEvent(event);
    hideError();

    var form = $('#addRecordForm');
    var button = $('#saveAddRecordButton');
    var spinner = $('#saveAddRecordSpinner');
    if (!form) return;

    if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
      showError('Заполните обязательные поля. Браузер подсветит первое незаполненное поле.');
      if (typeof form.reportValidity === 'function') form.reportValidity();
      return;
    }

    updateHiddenFormControls();
    var formData = new FormData(form);
    formData.set('task', form.dataset.mode === 'update' ? 'update' : 'create');
    formData.set('period', currentPeriod());
    formData.set('user', currentUserKey());
    if (currentRegion()) formData.set('region', currentRegion());
    if (form.dataset.originalInn) formData.set('original_inn', form.dataset.originalInn);

    if (button) button.disabled = true;
    if (spinner) spinner.classList.remove('hidden');

    fetchJson(API_URL, { method: 'POST', body: formData })
      .then(function (json) {
        showSuccess(json.message || 'Запись сохранена.');
        closeModal();
        return loadNewTable(true);
      })
      .catch(function (error) {
        showError(error.message);
      })
      .finally(function () {
        if (button) button.disabled = false;
        if (spinner) spinner.classList.add('hidden');
      });
  }

  function interceptExistingControls() {
    var addButton = $('#openAddRecordModal');
    if (addButton) {
      addButton.addEventListener('click', function (event) {
        if (state.mode !== 'new') return;
        stopEvent(event);
        loadPeriodDates()
          .then(function () {
            prepareFormForCreate();
            openModal();
          })
          .catch(function (error) { showError(error.message); });
      }, true);
    }

    var saveButton = $('#saveAddRecordButton');
    if (saveButton) {
      saveButton.addEventListener('click', function (event) {
        if (state.mode !== 'new') return;
        var form = $('#addRecordForm');
        if (form && typeof form.checkValidity === 'function' && !form.checkValidity()) {
          showError('Заполните обязательные поля. Браузер подсветит первое незаполненное поле.');
        }
      }, true);
    }

    var form = $('#addRecordForm');
    if (form) {
      form.addEventListener('submit', saveForm, true);
    }

    $$('.add-record-close').forEach(function (button) {
      button.addEventListener('click', function (event) {
        if (state.mode !== 'new') return;
        stopEvent(event);
        closeModal();
      }, true);
    });

    var table = $('#table');
    if (table) {
      table.addEventListener('click', function (event) {
        var button = event.target.closest('.new-commission-edit');
        if (!button || state.mode !== 'new') return;
        stopEvent(event);
        loadPeriodDates()
          .then(function () { return prepareFormForEdit(button.getAttribute('data-inn')); })
          .then(function () { openModal(); })
          .catch(function (error) { alert(error.message); });
      }, true);
    }

    var searchButton = $('#searchButton');
    if (searchButton) {
      searchButton.addEventListener('click', function (event) {
        if (state.mode !== 'new') return;
        stopEvent(event);
        state.search = $('#searchInput') ? $('#searchInput').value.trim() : '';
        loadNewTable(true).catch(function (error) { showPageError(error.message); });
        var reset = $('#resetButton');
        if (reset) reset.style.display = state.search ? '' : 'none';
      }, true);
    }

    var searchInput = $('#searchInput');
    if (searchInput) {
      searchInput.addEventListener('keydown', function (event) {
        if (state.mode !== 'new' || event.key !== 'Enter') return;
        stopEvent(event);
        state.search = searchInput.value.trim();
        loadNewTable(true).catch(function (error) { showPageError(error.message); });
      }, true);
    }

    var resetButton = $('#resetButton');
    if (resetButton) {
      resetButton.addEventListener('click', function (event) {
        if (state.mode !== 'new') return;
        stopEvent(event);
        state.search = '';
        if ($('#searchInput')) $('#searchInput').value = '';
        resetButton.style.display = 'none';
        loadNewTable(true).catch(function (error) { showPageError(error.message); });
      }, true);
    }

    var moreButton = $('#moreFilter');
    if (moreButton) {
      moreButton.addEventListener('click', function (event) {
        if (state.mode !== 'new') return;
        stopEvent(event);
        loadNewTable(false).catch(function (error) { showPageError(error.message); });
      }, true);
    }

    var periodSelect = $('#quartal_select');
    if (periodSelect) {
      periodSelect.addEventListener('change', function (event) {
        if (state.mode !== 'new') return;
        stopEvent(event);
        state.offset = 0;
        clearTableWithMessage('Загружается новая таблица...');
        loadPeriodDates()
          .then(function () { return loadNewTable(true); })
          .catch(function (error) { showPageError(error.message); });
      }, true);
    }

    var regionSelect = $('#regions_select');
    if (regionSelect) {
      regionSelect.addEventListener('change', function (event) {
        if (state.mode !== 'new') return;
        stopEvent(event);
        state.offset = 0;
        clearTableWithMessage('Загружается новая таблица...');
        loadNewTable(true).catch(function (error) { showPageError(error.message); });
      }, true);
    }
  }

  function init() {
    if (!$('#table') || !$('#addRecordForm')) return;
    insertModeSwitcher();
    injectProtocolFileBlock();
    injectFormHint();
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
