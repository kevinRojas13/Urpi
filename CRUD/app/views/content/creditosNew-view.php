
<div class="container is-fluid mb-6">
    <h1 class="title">Créditos</h1>
    <h2 class="subtitle">Nuevo</h2>
</div>

<div class="container pb-6 pt-6">
    <div class="columns">
        <!-- Card 1: Generar crédito -->
        <div class="column">
            <div class="box">
                <h3 class="title is-5">Generar crédito</h3>
                <form id="formCrearCredito" action="<?php echo APP_URL; ?>app/ajax/creditosAjax.php" method="POST" class="FormularioAjax" autocomplete="off">
                    <input type="hidden" name="modulo_credito" value="crear">
                    <input type="hidden" name="usuario_id" value="<?php echo $_SESSION['id']; ?>">
                    <div class="field">
                        <label class="label">Monto</label>
                        <div class="control"><input class="input" type="number" step="0.01" name="monto" required></div>
                    </div>
                    <div class="field">
                        <label class="label">Cuotas</label>
                        <div class="control"><input class="input" type="number" name="cuotas" min="1" required></div>
                    </div>
                    <div class="field">
                        <label class="label">Interés (%)</label>
                        <div class="control"><input class="input" type="number" step="0.01" name="interes" value="0"></div>
                    </div>
                    <div class="field">
                        <label class="label">Fecha inicio</label>
                        <div class="control"><input class="input" type="date" name="fecha_inicio" value="<?php echo date('Y-m-d'); ?>"></div>
                    </div>
                    <p class="has-text-centered mt-4">
                        <button class="button is-link" type="submit">Generar crédito</button>
                    </p>
                </form>
                <div id="respuestaCredito" class="mt-3"></div>
            </div>
        </div>

        <!-- Card 2: Ver cronograma -->
        <div class="column">
            <div class="box">
                <h3 class="title is-5">Ver cronograma</h3>
                <form id="formVerCronograma" class="box" onsubmit="return false;">
                    <div class="field">
                        <label class="label">ID Crédito</label>
                        <div class="control"><input class="input" type="number" id="credito_id" required></div>
                    </div>
                    <p class="has-text-centered">
                        <button id="btnVerCronograma" class="button is-info" type="button">Mostrar cronograma</button>
                    </p>
                </form>
                <div id="cronogramaResultado"></div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    // Formulario crear crédito (usa fetch)
    document.getElementById('formCrearCredito').addEventListener('submit',(e)=>{
        e.preventDefault();
        const form = e.target;
        const data = new FormData(form);
        fetch(form.action,{method:'POST',body:data})
            .then(r=>r.json())
            .then(j=>{
                const out = document.getElementById('respuestaCredito');
                out.innerText = j.mensaje || JSON.stringify(j);
                if(j.tipo === 'success' && j.credito_id){
                    // opcional: mostrar id en el formulario de cronograma
                    document.getElementById('credito_id').value = j.credito_id;
                }
            }).catch(err=>{
                document.getElementById('respuestaCredito').innerText = 'Error en la petición';
            });
    });

    // Botón ver cronograma
    document.getElementById('btnVerCronograma').addEventListener('click',()=>{
        const id = document.getElementById('credito_id').value;
        if(!id) return;
        const fd = new FormData();
        fd.append('modulo_credito','verCronograma');
        fd.append('credito_id',id);
        fetch('<?php echo APP_URL; ?>app/ajax/creditosAjax.php',{method:'POST',body:fd})
            .then(r=>r.json())
            .then(data=>{
                if(!Array.isArray(data) || data.length===0){
                    document.getElementById('cronogramaResultado').innerText = 'No hay cronograma para este crédito';
                    return;
                }
                let html = '<table class="table is-fullwidth"><thead><tr><th>#</th><th>Fecha</th><th>Monto</th><th>Saldo</th></tr></thead><tbody>';
                data.forEach(row=>{
                    html += `<tr><td>${row.cuota_num}</td><td>${row.fecha_pago}</td><td>${row.monto_cuota}</td><td>${row.saldo_restante}</td></tr>`;
                });
                html += '</tbody></table>';
                document.getElementById('cronogramaResultado').innerHTML = html;
            }).catch(()=>{ document.getElementById('cronogramaResultado').innerText = 'Error al cargar cronograma'; });
    });
});
</script>