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
    var user = currentUserKey();
    if (period) params.set('period', period);
    // В новой таблице регион не передаём с фронта: сервер сам берёт users.region
    // текущего пользователя и фильтрует записи только по нему.
    if (user) params.set('user', user);
    return params;
  }

  function fetchJson(url, options, timeoutMs) {
    options = options || {};
    var controller = null;
    var timeoutId = null;

    if (timeoutMs && window.AbortController) {
      controller = new AbortController();
      options.signal = controller.signal;
      timeoutId = setTimeout(function () { controller.abort(); }, timeoutMs);
    }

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
    }).catch(function (error) {
      if (error && error.name === 'AbortError') {
        throw new Error('Запрос не ответил за ' + Math.round((timeoutMs || 0) / 1000) + ' сек.');
      }
      throw error;
    }).finally(function () {
      if (timeoutId) clearTimeout(timeoutId);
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
    if (state.mode === 'new') {
      clearTableWithMessage(message, true);
      return;
    }
    alert(message);
  }

  function hideError() {
    var block = $('#addRecordError');
    if (block) block.classList.add('hidden');
  }


  var NEW_MODE_OPTIONAL_FIELD_NAMES = [
    'zvsp_count',
    'zvsp_debt'
  ];

  function escapeSelector(value) {
    if (window.CSS && typeof window.CSS.escape === 'function') {
      return window.CSS.escape(value);
    }
    return String(value).replace(/([\"'#.:,>+~*^$[\]\()=\>|\/@])/g, '\\$1');
  }

  function removeRequiredMark(label) {
    if (!label) return;
    var html = label.innerHTML;
    html = html.replace(/\s*<span[^>]*>\s*\*\s*<\/span>\s*/gi, '');
    html = html.replace(/\s*\*\s*$/g, '');
    label.innerHTML = html;
  }

  function makeNewModeOptionalFields() {
    var form = $('#addRecordForm');
    if (!form) return;

    NEW_MODE_OPTIONAL_FIELD_NAMES.forEach(function (name) {
      var selector = '[name="' + escapeSelector(name) + '"]';
      $$(selector, form).forEach(function (field) {
        field.required = false;
        field.removeAttribute('required');
        field.removeAttribute('aria-required');

        var label = null;
        if (field.id) {
          label = $('label[for="' + escapeSelector(field.id) + '"]', form);
        }
        if (!label && field.closest) {
          var group = field.closest('div');
          if (group) label = $('label', group);
        }
        removeRequiredMark(label);
      });
    });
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

  function ensureNewTable() {
    var table = $('#new-commissions-table');
    if (table) return table;

    table = document.createElement('table');
    table.id = 'new-commissions-table';
    table.className = 'border-collapse w-full hidden';
    table.innerHTML = '' +
      '<thead>' +
        '<tr class="sticky top-50 bg-white">' +
          '<th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">№</th>' +
          '<th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">ИНН</th>' +
          '<th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Наименование</th>' +
          '<th class="new-sum-header border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400" data-sum-index="1">Совокупная задолженность на дату (тыс. руб.)</th>' +
          '<th class="new-sum-header border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400" data-sum-index="2">Совокупная задолженность на дату (тыс. руб.)</th>' +
          '<th class="new-sum-header border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400" data-sum-index="3">Совокупная задолженность на дату (тыс. руб.)</th>' +
          '<th class="new-sum-header border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400" data-sum-index="4">Совокупная задолженность на дату (тыс. руб.)</th>' +
          '<th class="new-sum-header border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400" data-sum-index="5">Совокупная задолженность на дату (тыс. руб.)</th>' +
          '<th class="new-sum-header border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400" data-sum-index="6">Совокупная задолженность на дату (тыс. руб.)</th>' +
          '<th class="new-sum-header border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400" data-sum-index="7">Совокупная задолженность на дату (тыс. руб.)</th>' +
          '<th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Проведение комиссии</th>' +
          '<th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Результат взаимодействия с НП</th>' +
          '<th class="border border-gray-200 dark:border-gray-700 p-2 text-center text-gray-800 dark:text-gray-400">Файл</th>' +
        '</tr>' +
      '</thead>' +
      '<tbody></tbody>';

    var searchTable = $('#table-search');
    var oldTable = $('#table');
    if (searchTable && searchTable.parentNode) {
      searchTable.parentNode.insertBefore(table, searchTable.nextSibling);
    } else if (oldTable && oldTable.parentNode) {
      oldTable.parentNode.insertBefore(table, oldTable.nextSibling);
    }

    table.addEventListener('click', function (event) {
      var button = event.target.closest('.new-commission-edit');
      if (!button || state.mode !== 'new') return;
      stopEvent(event);
      loadPeriodDates()
        .then(function () { return prepareFormForEdit(button.getAttribute('data-inn')); })
        .then(function () { openModal(); })
        .catch(function (error) { alert(error.message); });
    }, true);

    return table;
  }

  function newTableBody() {
    var table = ensureNewTable();
    return table ? table.querySelector('tbody') : null;
  }

  function hideOldTables() {
    var oldTable = $('#table');
    var oldSearch = $('#table-search');
    var newTable = $('#new-commissions-table') || ensureNewTable();

    if (oldTable) {
      oldTable.classList.add('hidden');
      oldTable.classList.remove('block');
      oldTable.style.display = 'none';
    }

    if (oldSearch) {
      oldSearch.classList.add('hidden');
      oldSearch.style.display = 'none';
    }

    if (newTable) {
      newTable.classList.remove('hidden');
      newTable.style.display = '';
    }
  }

  function installLayoutGuard() {
    // В v5 намеренно не используем MutationObserver.
    // В старом проекте таблицы активно меняют class/style, и наблюдатель может
    // попасть в бесконечный цикл: старый JS показывает таблицу, новый JS прячет,
    // изменение снова вызывает observer. Поэтому старые таблицы скрываем только
    // в конкретных действиях нового режима.
  }

  function applyNewAddButtonStyle() {
    var oldButton = $('#openAddRecordModal');
    var newButton = $('#openNewRecordModal');

    if (!newButton) {
      newButton = document.createElement('button');
      newButton.id = 'openNewRecordModal';
      newButton.type = 'button';
      newButton.innerHTML = '<span class="text-lg leading-none">+</span><span>Добавить запись</span>';
      newButton.className = 'py-2 px-4 inline-flex justify-center items-center gap-2 rounded-md border font-medium bg-white text-gray-700 shadow-sm align-middle hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-blue-600 transition-all text-sm';

      if (oldButton && oldButton.parentNode) {
        oldButton.parentNode.insertBefore(newButton, oldButton.nextSibling);
      }
    }

    if (oldButton) oldButton.style.display = 'none';
    if (newButton) newButton.classList.toggle('hidden', state.mode !== 'new');
  }

  function clearTableWithMessage(message, error) {
    var tbody = newTableBody();
    if (!tbody) return;
    tbody.innerHTML = '<tr><td colspan="13" class="border border-gray-200 p-4 text-center ' + (error ? 'text-red-700' : 'text-gray-500') + '">' + escapeHtml(message) + '</td></tr>';
    hideOldTables();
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
    document.body.setAttribute('data-commission-mode', 'new');
    updateSwitcherButtons();
    toggleNewControls();
    hideOldTables();
    clearTableWithMessage('Загружается новая таблица...');

    window.setTimeout(function () {
      loadNewTable(true).catch(function (error) { showPageError(error.message); });
    }, 0);
  }

  function toggleNewControls() {
    applyNewAddButtonStyle();

    var moreButton = $('#moreFilter');
    if (moreButton) moreButton.classList.toggle('hidden', state.mode !== 'new');

    if (state.mode === 'new') {
      hideOldTables();
    } else {
      var newTable = $('#new-commissions-table');
      if (newTable) newTable.classList.add('hidden');
      var oldButton = $('#openAddRecordModal');
      if (oldButton) oldButton.style.display = 'none';
      var newButton = $('#openNewRecordModal');
      if (newButton) newButton.classList.add('hidden');
    }
  }

  function updateHiddenFormControls() {
    var periodInput = $('#add_record_period');
    var regionInput = $('#add_record_region');
    if (periodInput) periodInput.value = currentPeriod();
    if (regionInput) regionInput.value = currentRegion();
  }

  function loadPeriodDates() {
    return fetchJson(API_URL + '?' + apiParams({ task: 'period_dates' }).toString(), null, 4000)
      .then(function (json) {
        state.dates = json.data || [];
        renderSaldoRows();
        updateSaldoHeaders();
        return state.dates;
      })
      .catch(function () {
        state.dates = [];
        renderSaldoRows();
        updateSaldoHeaders();
        return state.dates;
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

    $$('.new-sum-header').forEach(function (header) {
      var index = Number(header.getAttribute('data-sum-index')) || 0;
      header.textContent = state.dates[index - 1]
        ? 'Совокупная задолженность на ' + formatDate(state.dates[index - 1]) + ' (тыс. руб.)'
        : 'Совокупная задолженность на дату (тыс. руб.)';
    });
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


  function updateDatesFromRows(rows) {
    if (state.dates.length || !rows || !rows.length) return;
    var dates = [];
    for (var i = 1; i <= 7; i++) {
      var found = '';
      for (var j = 0; j < rows.length; j++) {
        if (rows[j]['sum_date_' + i]) {
          found = rows[j]['sum_date_' + i];
          break;
        }
      }
      dates.push(found);
    }
    state.dates = dates.filter(function (date) { return !!date; });
    updateSaldoHeaders();
  }

  function loadNewTable(reset) {
    if (reset) state.offset = 0;
    hideOldTables();
    var params = apiParams({
      task: 'table',
      offset: String(state.offset),
      limit: String(state.limit),
      search: state.search
    });
    return fetchJson(API_URL + '?' + params.toString(), null, 10000).then(function (json) {
      var rows = json.data || [];
      updateDatesFromRows(rows);
      renderTable(rows, !reset);
      state.offset += rows.length;
      hideOldTables();

      var moreButton = $('#moreFilter');
      if (moreButton) moreButton.classList.toggle('hidden', rows.length < state.limit);
    });
  }

  function renderTable(rows, append) {
    var tbody = newTableBody();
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

    var footer = $('#saveAddRecordButton') ? $('#saveAddRecordButton').closest('.flex.justify-end, .flex.justify-end.items-center, .flex.justify-end.items-center.gap-x-2') : null;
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
    hint.textContent = 'Новая таблица: запись создаётся и редактируется полностью здесь. Регион проставляется автоматически по региону текущего пользователя; селектор региона в новой таблице не используется. Старые импортированные записи сюда не попадают.';
    success.parentNode.insertBefore(hint, success.nextSibling);
  }

  function compactModalLayout() {
    var modal = $('#addRecordModal');
    var form = $('#addRecordForm');
    if (!modal || !form) return;
    makeNewModeOptionalFields();

    var inner = modal.firstElementChild;
    if (inner) {
      inner.className = 'hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all lg:max-w-4xl lg:w-full m-3 lg:mx-auto';
    }

    var scrollBody = null;
    $$('div', form).some(function (div) {
      if ((div.className || '').indexOf('overflow-y-auto') !== -1) {
        scrollBody = div;
        return true;
      }
      return false;
    });

    if (scrollBody) {
      scrollBody.className = 'p-4 space-y-4 max-h-screen overflow-y-auto';
      Array.prototype.slice.call(scrollBody.children).forEach(function (child) {
        if (!child.id || ['addRecordError', 'addRecordSuccess', 'newAddRecordHint'].indexOf(child.id) === -1) {
          child.classList.add('border', 'border-gray-200', 'rounded-lg', 'p-4', 'bg-white');
        }
      });
    }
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
    makeNewModeOptionalFields();
    form.dataset.mode = 'create';
    form.dataset.originalInn = '';
    updateHiddenFormControls();
    renderSaldoRows();
    renderFiles([]);
    hideError();
    compactModalLayout();
    var title = $('#addRecordModal h3');
    if (title) title.textContent = 'Добавление записи в новую таблицу';
    var saveText = $('#saveAddRecordText');
    if (saveText) saveText.textContent = 'Сохранить запись';
  }

  function prepareFormForEdit(inn) {
    var form = $('#addRecordForm');
    if (!form) return Promise.resolve();
    form.reset();
    makeNewModeOptionalFields();
    hideError();
    var params = apiParams({ task: 'getinfo', inn: inn });
    return fetchJson(API_URL + '?' + params.toString(), null, 10000).then(function (json) {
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
      compactModalLayout();

      var title = $('#addRecordModal h3');
      if (title) title.textContent = 'Редактирование записи ' + (data.inn || inn);
      var saveText = $('#saveAddRecordText');
      if (saveText) saveText.textContent = 'Сохранить изменения';
    });
  }

  function openModal() {
    var modal = $('#addRecordModal');
    if (!modal) return;

    compactModalLayout();

    if (window.HSOverlay && typeof window.HSOverlay.open === 'function') {
      window.HSOverlay.open(modal);
      setTimeout(compactModalLayout, 0);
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

    makeNewModeOptionalFields();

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
    // region намеренно не отправляем: API привязывает запись к users.region текущего пользователя.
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

  function openCreateModal(event) {
    if (state.mode !== 'new') return;
    stopEvent(event);
    loadPeriodDates()
      .then(function () {
        prepareFormForCreate();
        openModal();
      })
      .catch(function (error) { showError(error.message); });
  }

  function runSearch(event) {
    if (state.mode !== 'new') return;
    stopEvent(event);
    state.search = $('#searchInput') ? $('#searchInput').value.trim() : '';
    hideOldTables();
    clearTableWithMessage('Загружается новая таблица...');
    loadNewTable(true).catch(function (error) { showPageError(error.message); });
    var reset = $('#resetButton');
    if (reset) reset.style.display = state.search ? '' : 'none';
  }

  function interceptExistingControls() {
    var oldAddButton = $('#openAddRecordModal');
    if (oldAddButton) {
      oldAddButton.addEventListener('click', openCreateModal, true);
    }

    var newAddButton = $('#openNewRecordModal');
    if (newAddButton) {
      newAddButton.addEventListener('click', openCreateModal, true);
    }

    var saveButton = $('#saveAddRecordButton');
    if (saveButton) {
      saveButton.addEventListener('click', function (event) {
        if (state.mode !== 'new') return;
        var form = $('#addRecordForm');
        makeNewModeOptionalFields();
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

    var searchButton = $('#searchButton');
    if (searchButton) {
      searchButton.addEventListener('click', runSearch, true);
    }

    var searchInput = $('#searchInput');
    if (searchInput) {
      searchInput.addEventListener('keydown', function (event) {
        if (state.mode !== 'new' || event.key !== 'Enter') return;
        runSearch(event);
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
        hideOldTables();
        clearTableWithMessage('Загружается новая таблица...');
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
        hideOldTables();
        clearTableWithMessage('Загружается новая таблица...');
        loadNewTable(true).catch(function (error) { showPageError(error.message); });
      }, true);
    }

    var regionSelect = $('#regions_select');
    if (regionSelect) {
      regionSelect.addEventListener('change', function (event) {
        if (state.mode !== 'new') return;
        stopEvent(event);
        state.offset = 0;
        hideOldTables();
        clearTableWithMessage('Загружается новая таблица...');
        loadNewTable(true).catch(function (error) { showPageError(error.message); });
      }, true);
    }
  }

  function init() {
    if (!$('#table') || !$('#addRecordForm')) return;
    ensureNewTable();
    insertModeSwitcher();
    applyNewAddButtonStyle();
    injectProtocolFileBlock();
    injectFormHint();
    compactModalLayout();
    makeNewModeOptionalFields();
    interceptExistingControls();
    installLayoutGuard();
    updateSwitcherButtons();
    toggleNewControls();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
