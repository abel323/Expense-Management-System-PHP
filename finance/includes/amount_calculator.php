<!-- Compact Floating Pop-up Amount Calculator -->
<div id="miniCalcPopup" class="card shadow-lg border-0" style="display:none; position:fixed; z-index:2000; width:240px;">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2 px-3">
        <span class="small fw-bold"><i class="bi bi-calculator me-1"></i>Calculator</span>
        <button type="button" class="btn-close btn-close-white btn-sm" onclick="closeMiniCalc()"></button>
    </div>
    <div class="card-body p-2 bg-light">
        <div id="miniCalcExpr" class="text-end text-muted small px-1" style="min-height: 18px; font-size: 0.78rem;"></div>
        <input type="text" id="miniCalcScreen" class="form-control form-control-sm fw-bold text-end mb-2 bg-white" readonly value="0">

        <div class="row g-1">
            <div class="col-3"><button type="button" class="btn btn-sm btn-outline-danger w-100 fw-bold" onclick="mcClear()">C</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-outline-secondary w-100 fw-bold" onclick="mcBack()"><i class="bi bi-backspace"></i></button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-outline-primary w-100 fw-bold" onclick="mcPress('/')">÷</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-outline-primary w-100 fw-bold" onclick="mcPress('*')">×</button></div>

            <div class="col-3"><button type="button" class="btn btn-sm btn-white bg-white border w-100 fw-bold" onclick="mcPress('7')">7</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-white bg-white border w-100 fw-bold" onclick="mcPress('8')">8</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-white bg-white border w-100 fw-bold" onclick="mcPress('9')">9</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-outline-primary w-100 fw-bold" onclick="mcPress('-')">−</button></div>

            <div class="col-3"><button type="button" class="btn btn-sm btn-white bg-white border w-100 fw-bold" onclick="mcPress('4')">4</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-white bg-white border w-100 fw-bold" onclick="mcPress('5')">5</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-white bg-white border w-100 fw-bold" onclick="mcPress('6')">6</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-outline-primary w-100 fw-bold" onclick="mcPress('+')">+</button></div>

            <div class="col-3"><button type="button" class="btn btn-sm btn-white bg-white border w-100 fw-bold" onclick="mcPress('1')">1</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-white bg-white border w-100 fw-bold" onclick="mcPress('2')">2</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-white bg-white border w-100 fw-bold" onclick="mcPress('3')">3</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-primary w-100 fw-bold" onclick="mcEval()">=</button></div>

            <div class="col-6"><button type="button" class="btn btn-sm btn-white bg-white border w-100 fw-bold" onclick="mcPress('0')">0</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-white bg-white border w-100 fw-bold" onclick="mcPress('.')">.</button></div>
            <div class="col-3"><button type="button" class="btn btn-sm btn-success w-100 fw-bold" title="Insert into amount" onclick="mcApply()">OK</button></div>
        </div>
    </div>
</div>

<script>
let mcInput = null;
let mcExpr = '';

// Automatically attach a small calculator button to any input with class "amount-calc" or attribute "data-calc"
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('input.amount-calc, input[data-calc]').forEach(function (input) {
        if (input.dataset.calcAttached) return;
        input.dataset.calcAttached = 'true';

        // If not already inside an .input-group, wrap it cleanly
        let group = input.closest('.input-group');
        if (!group) {
            group = document.createElement('div');
            group.className = 'input-group';
            input.parentNode.insertBefore(group, input);
            group.appendChild(input);
        }

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-outline-secondary';
        btn.title = 'Calculate amount';
        btn.innerHTML = '<i class="bi bi-calculator"></i>';
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            openMiniCalc(input, btn);
        });

        group.appendChild(btn);
    });
});

function openMiniCalc(inputEl, anchorEl) {
    mcInput = inputEl;
    const current = parseFloat(inputEl.value);
    mcExpr = (!isNaN(current) && current !== 0) ? String(current) : '';
    mcRender();

    const popup = document.getElementById('miniCalcPopup');
    popup.style.display = 'block';

    // Position pop-up near the button/input while staying inside viewport
    const rect = anchorEl.getBoundingClientRect();
    const popupWidth = 240;
    const popupHeight = 295;

    let left = rect.right - popupWidth;
    if (left < 10) left = 10;
    if (left + popupWidth > window.innerWidth - 10) left = window.innerWidth - popupWidth - 10;

    let top = rect.bottom + 6;
    if (top + popupHeight > window.innerHeight - 10) {
        top = Math.max(10, rect.top - popupHeight - 6);
    }

    popup.style.left = left + 'px';
    popup.style.top = top + 'px';
}

function closeMiniCalc() {
    document.getElementById('miniCalcPopup').style.display = 'none';
}

function mcPress(ch) {
    const ops = ['+', '-', '*', '/'];
    const last = mcExpr.slice(-1);
    if (ops.includes(ch) && ops.includes(last)) {
        mcExpr = mcExpr.slice(0, -1) + ch;
    } else if (mcExpr === '' && ['+', '*', '/'].includes(ch)) {
        return;
    } else {
        mcExpr += ch;
    }
    mcRender();
}

function mcClear() {
    mcExpr = '';
    mcRender();
}

function mcBack() {
    mcExpr = mcExpr.slice(0, -1);
    mcRender();
}

function mcCompute(expr) {
    const clean = expr.replace(/[^0-9+\-*/.()\s]/g, '').trim();
    if (!clean) return 0;

    let i = 0;
    function parseExpr() {
        let v = parseTerm();
        while (clean[i] === '+' || clean[i] === '-') {
            const op = clean[i++];
            const r = parseTerm();
            v = op === '+' ? v + r : v - r;
        }
        return v;
    }
    function parseTerm() {
        let v = parseFactor();
        while (clean[i] === '*' || clean[i] === '/') {
            const op = clean[i++];
            const r = parseFactor();
            if (op === '/') {
                if (r === 0) throw new Error('Div0');
                v /= r;
            } else {
                v *= r;
            }
        }
        return v;
    }
    function parseFactor() {
        if (clean[i] === '+') { i++; return parseFactor(); }
        if (clean[i] === '-') { i++; return -parseFactor(); }
        if (clean[i] === '(') {
            i++;
            const v = parseExpr();
            if (clean[i] === ')') i++;
            return v;
        }
        const start = i;
        while (i < clean.length && /[0-9.]/.test(clean[i])) i++;
        const num = parseFloat(clean.slice(start, i));
        return isNaN(num) ? 0 : num;
    }

    const res = parseExpr();
    if (!isFinite(res) || isNaN(res)) throw new Error('NaN');
    return Math.round((res + Number.EPSILON) * 100) / 100;
}

function mcEval() {
    if (!mcExpr) return;
    try {
        mcExpr = String(mcCompute(mcExpr));
        mcRender();
    } catch (e) {
        document.getElementById('miniCalcScreen').value = 'Error';
    }
}

function mcApply() {
    if (!mcInput) return;
    try {
        const val = mcExpr ? mcCompute(mcExpr) : 0;
        mcInput.value = val.toFixed(2);
        mcInput.dispatchEvent(new Event('input', { bubbles: true }));
        mcInput.dispatchEvent(new Event('change', { bubbles: true }));
    } catch (e) {}
    closeMiniCalc();
}

function mcRender() {
    document.getElementById('miniCalcExpr').textContent = mcExpr || '';
    try {
        const preview = mcExpr ? mcCompute(mcExpr) : 0;
        document.getElementById('miniCalcScreen').value = preview.toFixed(2);
    } catch (e) {
        document.getElementById('miniCalcScreen').value = '...';
    }
}

// Close pop-up when clicking outside
document.addEventListener('click', function (e) {
    const popup = document.getElementById('miniCalcPopup');
    if (!popup || popup.style.display === 'none') return;
    if (!popup.contains(e.target) && !e.target.closest('button[title="Calculate amount"]')) {
        closeMiniCalc();
    }
});
</script>