<?php $nivelActual = $_GET['nivel'] ?? 'facil'; ?>

<!-- Stats bar -->
<div class="row g-3 mb-4 justify-content-center">
    <div class="col-auto"><div class="stat-card p-3 text-center" style="min-width:100px;border:none;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.06);background:#fff;">
        <div class="text-muted small">Intentos</div><div class="fw-bold fs-4" id="intentos">0</div>
    </div></div>
    <div class="col-auto"><div class="stat-card p-3 text-center" style="min-width:100px;border:none;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.06);background:#fff;">
        <div class="text-muted small">Pares</div><div class="fw-bold fs-4" id="pares">0 / <?= $tablero['pares'] ?></div>
    </div></div>
    <div class="col-auto"><div class="stat-card p-3 text-center" style="min-width:100px;border:none;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,.06);background:#fff;">
        <div class="text-muted small">Tiempo</div><div class="fw-bold fs-4" id="timer">0s</div>
    </div></div>
    <div class="col-auto d-flex align-items-center gap-2">
        <?php foreach ($niveles as $k => $n): ?>
        <a href="index.php?nivel=<?= $k ?>"
           class="btn btn-sm rounded-pill <?= $nivelActual === $k ? 'btn-primary' : 'btn-outline-secondary' ?>">
            <?= $n['label'] ?>
        </a>
        <?php endforeach; ?>
        <a href="index.php?nivel=<?= $nivelActual ?>" class="btn btn-sm btn-outline-danger rounded-pill">
            <i class="bi bi-arrow-counterclockwise"></i>
        </a>
    </div>
</div>

<!-- Tablero -->
<div class="d-flex justify-content-center">
    <div id="tablero" style="
        display:grid;
        grid-template-columns:repeat(<?= $tablero['cols'] ?>, 1fr);
        gap:12px;
        max-width:<?= $tablero['cols'] * 90 ?>px;
        width:100%;
    ">
        <?php foreach ($tablero['cartas'] as $i => $emoji): ?>
        <div class="carta" data-emoji="<?= $emoji ?>" data-index="<?= $i ?>" onclick="voltear(this)"
             style="
                aspect-ratio:1;
                cursor:pointer;
                border-radius:14px;
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:clamp(1.4rem,3vw,2rem);
                background:linear-gradient(135deg,#0f3460,#e94560);
                box-shadow:0 4px 12px rgba(0,0,0,.15);
                transition:transform .3s, opacity .3s;
                user-select:none;
             ">
            <span class="emoji" style="display:none;"><?= $emoji ?></span>
            <i class="bi bi-question-lg text-white" style="font-size:1.5rem;"></i>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal victoria -->
<div class="modal fade" id="modalVictoria" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 text-center p-4">
            <div style="font-size:4rem;">🎉</div>
            <h4 class="fw-bold mt-2">¡Ganaste!</h4>
            <p class="text-muted" id="resumenFinal"></p>
            <div class="d-flex gap-2 justify-content-center mt-3">
                <a href="index.php?nivel=<?= $nivelActual ?>" class="btn btn-primary rounded-pill px-4">Jugar de nuevo</a>
                <?php $nivArr = array_keys($niveles); $idx = array_search($nivelActual, $nivArr); ?>
                <?php if ($idx < count($nivArr)-1): ?>
                <a href="index.php?nivel=<?= $nivArr[$idx+1] ?>" class="btn btn-outline-primary rounded-pill px-4">Subir nivel</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
const TOTAL_PARES = <?= $tablero['pares'] ?>;
let seleccionadas = [], paresEncontrados = 0, intentos = 0, bloqueado = false;
let timerInterval, segundos = 0, juegoIniciado = false;

function voltear(carta) {
    if (bloqueado || carta.classList.contains('encontrada') || seleccionadas.includes(carta)) return;

    if (!juegoIniciado) {
        juegoIniciado = true;
        timerInterval = setInterval(() => { segundos++; document.getElementById('timer').textContent = segundos + 's'; }, 1000);
    }

    mostrarCarta(carta);
    seleccionadas.push(carta);

    if (seleccionadas.length === 2) {
        intentos++;
        document.getElementById('intentos').textContent = intentos;
        bloqueado = true;

        const [a, b] = seleccionadas;
        if (a.dataset.emoji === b.dataset.emoji) {
            a.classList.add('encontrada');
            b.classList.add('encontrada');
            a.style.background = 'linear-gradient(135deg,#198754,#20c997)';
            b.style.background = 'linear-gradient(135deg,#198754,#20c997)';
            paresEncontrados++;
            document.getElementById('pares').textContent = paresEncontrados + ' / ' + TOTAL_PARES;
            seleccionadas = [];
            bloqueado = false;
            if (paresEncontrados === TOTAL_PARES) ganar();
        } else {
            setTimeout(() => {
                ocultarCarta(a);
                ocultarCarta(b);
                seleccionadas = [];
                bloqueado = false;
            }, 900);
        }
    }
}

function mostrarCarta(carta) {
    carta.querySelector('.bi').style.display = 'none';
    carta.querySelector('.emoji').style.display = 'block';
    carta.style.background = '#fff';
    carta.style.boxShadow = '0 4px 16px rgba(0,0,0,.12)';
    carta.style.transform = 'scale(1.05)';
}

function ocultarCarta(carta) {
    carta.querySelector('.bi').style.display = '';
    carta.querySelector('.emoji').style.display = 'none';
    carta.style.background = 'linear-gradient(135deg,#0f3460,#e94560)';
    carta.style.boxShadow = '0 4px 12px rgba(0,0,0,.15)';
    carta.style.transform = '';
}

function ganar() {
    clearInterval(timerInterval);
    document.getElementById('resumenFinal').textContent =
        `Lo lograste en ${segundos} segundos con ${intentos} intentos.`;
    new bootstrap.Modal(document.getElementById('modalVictoria')).show();
}
</script>
