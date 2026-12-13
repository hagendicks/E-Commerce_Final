/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted section: Reviewing asynchronous cart/API interactions, UI updates, confirmation dialogs, and event handling.
 */

(function () {
    function askConfirm(message, onYes) {
        var overlay = document.createElement('div');
        overlay.className = 'modal-overlay';
        overlay.innerHTML = '<div class="modal" role="dialog" aria-modal="true"><h3>Please confirm</h3><p></p><div class="modal-actions"><button type="button" class="modal-cancel">Cancel</button><button type="button" class="modal-ok">Yes, continue</button></div></div>';
        overlay.querySelector('p').textContent = message;
        document.body.appendChild(overlay);
        requestAnimationFrame(function () { overlay.classList.add('open'); });
        function close() {
            overlay.classList.remove('open');
            setTimeout(function () { overlay.remove(); }, 200);
            document.removeEventListener('keydown', onKey);
        }
        function onKey(e) { if (e.key === 'Escape') { close(); } }
        document.addEventListener('keydown', onKey);
        overlay.querySelector('.modal-cancel').addEventListener('click', close);
        overlay.addEventListener('click', function (e) { if (e.target === overlay) { close(); } });
        overlay.querySelector('.modal-ok').addEventListener('click', function () { close(); onYes(); });
        overlay.querySelector('.modal-cancel').focus();
    }

    document.documentElement.classList.add('js');

    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
    var apiUrl = document.body.getAttribute('data-cart-api');
    var timers = {};

    function toast(message, type) {
        var root = document.getElementById('toastRoot');
        if (!root) {
            return;
        }
        var item = document.createElement('div');
        item.className = 'toast toast-' + (type || 'success');
        item.setAttribute('role', 'status');
        item.textContent = message;
        root.appendChild(item);
        window.setTimeout(function () {
            item.classList.add('toast-leave');
            window.setTimeout(function () {
                item.remove();
            }, 350);
        }, 3200);
    }

    function callApi(action, productId, qty) {
        var body = new URLSearchParams();
        body.set('action', action);
        body.set('product_id', productId);
        body.set('qty', qty || 1);
        return fetch(apiUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'X-CSRF-Token': csrf,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: body
        }).then(function (response) {
            return response.json().catch(function () {
                return { success: false, error: 'Unexpected response from the server.' };
            });
        });
    }

    function bump(element) {
        element.classList.remove('bump');
        void element.offsetWidth;
        element.classList.add('bump');
    }

    function updateHeader(data) {
        document.querySelectorAll('[data-cart-count]').forEach(function (element) {
            element.textContent = data.count;
            bump(element);
        });
        document.querySelectorAll('[data-cart-total]').forEach(function (element) {
            element.textContent = data.total;
        });
    }

    function showEmptyCart() {
        var layout = document.getElementById('cart-layout');
        var template = document.getElementById('empty-cart-template');
        if (layout && template) {
            layout.replaceWith(template.content.cloneNode(true));
        }
        var heading = document.getElementById('cart-heading-count');
        if (heading) {
            heading.textContent = '';
        }
    }

    function refreshCartPage(data) {
        var rows = document.querySelectorAll('.cart-item');
        var byId = {};
        data.items.forEach(function (item) {
            byId[item.product_id] = item;
        });
        rows.forEach(function (row) {
            var item = byId[row.getAttribute('data-product-id')];
            if (!item) {
                return;
            }
            var input = row.querySelector('.qty-input');
            input.value = item.qty;
            input.setAttribute('data-last', item.qty);
            var line = row.querySelector('[data-line-total]');
            if (line.textContent !== item.line_total) {
                line.textContent = item.line_total;
                bump(line);
            }
            row.classList.remove('is-updating');
        });
        document.querySelectorAll('[data-summary-total]').forEach(function (element) {
            element.textContent = data.total;
            bump(element);
        });
        document.querySelectorAll('[data-summary-count]').forEach(function (element) {
            element.textContent = data.count + (data.count === 1 ? ' item' : ' items');
        });
        var heading = document.getElementById('cart-heading-count');
        if (heading) {
            heading.textContent = '(' + data.count + (data.count === 1 ? ' item)' : ' items)');
        }
        if (data.count === 0) {
            showEmptyCart();
        }
    }

    function sendQuantity(row) {
        var input = row.querySelector('.qty-input');
        row.classList.add('is-updating');
        callApi('update', row.getAttribute('data-product-id'), input.value).then(function (data) {
            if (!data.success) {
                input.value = input.getAttribute('data-last');
                row.classList.remove('is-updating');
                toast(data.error, 'error');
                return;
            }
            updateHeader(data);
            refreshCartPage(data);
            if (data.message.indexOf('Only') === 0) {
                toast(data.message, 'error');
            }
        }).catch(function () {
            row.classList.remove('is-updating');
            toast('Could not reach the server. Please try again.', 'error');
        });
    }

    function scheduleQuantity(row) {
        var id = row.getAttribute('data-product-id');
        window.clearTimeout(timers[id]);
        timers[id] = window.setTimeout(function () {
            sendQuantity(row);
        }, 450);
    }

    function removeRow(row) {
        var id = row.getAttribute('data-product-id');
        row.classList.add('removing');
        callApi('remove', id).then(function (data) {
            if (!data.success) {
                row.classList.remove('removing');
                toast(data.error, 'error');
                return;
            }
            window.setTimeout(function () {
                row.remove();
                updateHeader(data);
                refreshCartPage(data);
                toast(data.message, 'success');
            }, 380);
        }).catch(function () {
            row.classList.remove('removing');
            toast('Could not reach the server. Please try again.', 'error');
        });
    }

    function addToCart(form) {
        var button = form.querySelector('button');
        var productId = form.querySelector('[name="add_cart"]').value;
        var qtyField = form.querySelector('[name="qty"]');
        if (button) {
            button.disabled = true;
        }
        callApi('add', productId, qtyField ? qtyField.value : 1).then(function (data) {
            if (button) {
                button.disabled = false;
            }
            if (!data.success) {
                toast(data.error, 'error');
                return;
            }
            updateHeader(data);
            toast(data.message, 'success');
            if (button) {
                button.classList.add('added');
                window.setTimeout(function () {
                    button.classList.remove('added');
                }, 1200);
            }
        }).catch(function () {
            form.submit();
        });
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;
        var message = form.getAttribute('data-confirm');
        if (message && !form.dataset.confirmed) {
            event.preventDefault();
            askConfirm(message, function () {
                form.dataset.confirmed = '1';
                if (form.requestSubmit) {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            });
            return;
        }
        if (apiUrl && form.getAttribute('action') && /add_to_cart_action\.php$/.test(form.getAttribute('action'))) {
            event.preventDefault();
            addToCart(form);
            return;
        }
        if (apiUrl && form.classList.contains('remove-form')) {
            event.preventDefault();
            removeRow(form.closest('.cart-item'));
        }
    });

    document.addEventListener('click', function (event) {
        var step = event.target.closest('[data-step]');
        if (!step) {
            return;
        }
        var row = step.closest('.cart-item');
        var input = row.querySelector('.qty-input');
        var next = (parseInt(input.value, 10) || 1) + parseInt(step.getAttribute('data-step'), 10);
        if (next < 1) {
            return;
        }
        input.value = next;
        scheduleQuantity(row);
    });

    document.addEventListener('input', function (event) {
        if (event.target.classList && event.target.classList.contains('qty-input')) {
            scheduleQuantity(event.target.closest('.cart-item'));
        }
    });
})();

(function () {
    function ready(fn) {
        if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
    }

    function countUp(el) {
        var target = parseFloat(el.getAttribute('data-count')) || 0;
        var decimals = parseInt(el.getAttribute('data-decimals'), 10) || 0;
        var prefix = el.getAttribute('data-prefix') || '';
        var start = null;
        var duration = 900;
        function format(v) {
            return prefix + v.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
        }
        function step(ts) {
            if (start === null) { start = ts; }
            var t = Math.min((ts - start) / duration, 1);
            var eased = 1 - Math.pow(1 - t, 3);
            el.textContent = format(target * eased);
            if (t < 1) { requestAnimationFrame(step); }
        }
        requestAnimationFrame(step);
    }

    function statusClass(text) {
        var t = text.trim().toLowerCase();
        var good = ['paid', 'completed', 'active', 'healthy', 'recovered', 'delivered', 'yes'];
        var warn = ['pending', 'scheduled', 'open', 'in progress', 'under treatment', 'cash on delivery'];
        var bad = ['cancelled', 'missed', 'closed', 'dead', 'sick', 'failed', 'overdue'];
        if (good.indexOf(t) > -1) { return 'pill-good'; }
        if (warn.indexOf(t) > -1) { return 'pill-warn'; }
        if (bad.indexOf(t) > -1) { return 'pill-bad'; }
        return '';
    }

    function enhanceTable(wrap) {
        var table = wrap.querySelector('table');
        if (!table) { return; }
        var rows = Array.prototype.slice.call(table.querySelectorAll('tr'));
        var head = rows.shift();
        if (!head || !head.querySelector('th')) { return; }
        if (rows.length === 0) { return; }

        rows.forEach(function (row) {
            Array.prototype.forEach.call(row.children, function (cell, idx) {
                var title = head.children[idx] ? head.children[idx].textContent.trim().toLowerCase() : '';
                if (title.indexOf('status') > -1 || title.indexOf('payment') > -1) {
                    var cls = statusClass(cell.textContent);
                    if (cls) {
                        cell.innerHTML = '<span class="pill ' + cls + '">' + cell.innerHTML + '</span>';
                    }
                }
            });
        });

        var bar = document.createElement('div');
        bar.className = 'table-tools';
        bar.innerHTML = '<input type="search" class="table-search" placeholder="Search this table..." aria-label="Search table"><span class="table-count"></span>';
        wrap.parentNode.insertBefore(bar, wrap);
        var input = bar.querySelector('input');
        var counter = bar.querySelector('.table-count');
        var emptyRow = document.createElement('p');
        emptyRow.className = 'table-empty';
        emptyRow.textContent = 'No records match your search.';
        emptyRow.hidden = true;
        wrap.appendChild(emptyRow);

        function refresh() {
            var q = input.value.trim().toLowerCase();
            var shown = 0;
            rows.forEach(function (row) {
                var match = q === '' || row.textContent.toLowerCase().indexOf(q) > -1;
                row.style.display = match ? '' : 'none';
                if (match) { shown++; }
            });
            counter.textContent = shown + ' of ' + rows.length + ' records';
            emptyRow.hidden = shown !== 0;
        }
        input.addEventListener('input', refresh);
        refresh();

        var sortDir = {};
        Array.prototype.forEach.call(head.children, function (th, idx) {
            if (/action/i.test(th.textContent)) { return; }
            th.classList.add('sortable');
            th.setAttribute('tabindex', '0');
            function sort() {
                var dir = sortDir[idx] === 'asc' ? 'desc' : 'asc';
                sortDir = {};
                sortDir[idx] = dir;
                Array.prototype.forEach.call(head.children, function (h) { h.classList.remove('sort-asc', 'sort-desc'); });
                th.classList.add('sort-' + dir);
                var parent = rows[0].parentNode;
                rows.sort(function (a, b) {
                    var x = a.children[idx].textContent.trim();
                    var y = b.children[idx].textContent.trim();
                    var nx = parseFloat(x.replace(/[^0-9.\-]/g, ''));
                    var ny = parseFloat(y.replace(/[^0-9.\-]/g, ''));
                    var cmp = (!isNaN(nx) && !isNaN(ny) && /\d/.test(x) && /\d/.test(y)) ? nx - ny : x.localeCompare(y, undefined, { numeric: true });
                    return dir === 'asc' ? cmp : -cmp;
                });
                rows.forEach(function (row) { parent.appendChild(row); });
            }
            th.addEventListener('click', sort);
            th.addEventListener('keydown', function (e) { if (e.key === 'Enter') { sort(); } });
        });
    }

    function collapseForm(panel) {
        var heading = panel.previousElementSibling;
        var editing = /^edit/i.test(heading ? heading.textContent.trim() : '') || panel.querySelector('input[name="record_id"], input[name$="_id"][type="hidden"]:not([name="csrf"])');
        var hasError = document.querySelector('.flash.error');
        var toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'form-toggle';
        var open = !!(editing || hasError);
        function sync() {
            panel.classList.toggle('collapsed', !open);
            toggle.textContent = open ? 'Hide form' : '+ Add new record';
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        toggle.addEventListener('click', function () {
            open = !open;
            sync();
            if (open) {
                var first = panel.querySelector('input:not([type=hidden]), select, textarea');
                if (first) { first.focus(); }
            }
        });
        panel.parentNode.insertBefore(toggle, panel);
        sync();
    }

    function enhanceForms() {
        document.querySelectorAll('.admin-container form.panel').forEach(function (form) {
            if (form.dataset.noCollapse !== undefined) { return; }
            if (document.querySelector('.admin-container .table-wrap')) { collapseForm(form); }
            var textareas = form.querySelectorAll('textarea');
            textareas.forEach(function (ta) {
                var max = parseInt(ta.getAttribute('maxlength'), 10);
                if (!max) { return; }
                var note = document.createElement('small');
                note.className = 'char-note';
                ta.parentNode.appendChild(note);
                function upd() { note.textContent = ta.value.length + ' / ' + max; }
                ta.addEventListener('input', upd);
                upd();
            });
            form.addEventListener('submit', function () {
                var btn = form.querySelector('button:not([type=button])');
                if (btn) {
                    setTimeout(function () { btn.disabled = true; btn.textContent = 'Saving...'; }, 0);
                }
            });
        });
    }

    function autoDismissFlash() {
        document.querySelectorAll('.flash.success').forEach(function (flash) {
            setTimeout(function () {
                flash.style.transition = 'opacity .5s, transform .5s';
                flash.style.opacity = '0';
                flash.style.transform = 'translateY(-6px)';
                setTimeout(function () { flash.remove(); }, 520);
            }, 4500);
        });
    }

    ready(function () {
        document.querySelectorAll('[data-count]').forEach(countUp);
        document.querySelectorAll('.admin-container .table-wrap').forEach(enhanceTable);
        enhanceForms();
        autoDismissFlash();
    });
})();

(function () {
    var toggle = document.getElementById('sidebarToggle');
    if (!toggle) { return; }
    var root = document.documentElement;
    function sync() {
        var collapsed = root.classList.contains('sidebar-collapsed');
        toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        toggle.setAttribute('aria-label', collapsed ? 'Open the sidebar' : 'Collapse the sidebar');
    }
    toggle.addEventListener('click', function () {
        root.classList.toggle('sidebar-collapsed');
        try {
            localStorage.setItem('sidebarCollapsed', root.classList.contains('sidebar-collapsed') ? '1' : '0');
        } catch (error) {}
        sync();
    });
    sync();
})();

(function () {
    var form = document.getElementById('order-status-form');
    if (!form) { return; }
    var select = form.querySelector('select[name="order_status"]');
    function sync() {
        if (select.value === 'cancelled') {
            form.setAttribute('data-confirm', 'Cancel this order? The stock will be returned and this cannot be undone.');
        } else {
            form.removeAttribute('data-confirm');
        }
        delete form.dataset.confirmed;
    }
    select.addEventListener('change', sync);
    sync();
})();