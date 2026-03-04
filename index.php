<?php include('layouts/header.php'); ?>

<div class="page-wrap">
   <div class="card card-app">
      <div class="hero">
         <h1>Descubra seu signo</h1>
         <p>Informe sua data de nascimento para ver o signo e uma descrição.</p>
      </div>

      <div class="content">
         <form id="signo-form" method="POST" action="show_zodiac_sign.php" class="row g-3">
            <div class="col-12">
               <label for="data_nascimento" class="form-label fw-semibold">Data de nascimento</label>
               <input type="date" class="form-control form-control-lg" id="data_nascimento" name="data_nascimento" required>
               <div class="form-text">Escolha uma data válida.</div>
            </div>

            <div class="col-12 d-grid">
               <button type="submit" class="btn btn-primary btn-lg fw-semibold">Descobrir</button>
            </div>
         </form>

         <div class="mt-3 small-muted">
            Dica: se quiser, teste com datas como 21/05, 10/11, 01/01.
         </div>
      </div>
   </div>
</div>

</body>
</html>