<?php
include('layouts/header.php');

function parseBirthDate(string $dateStr): array {
   $dateStr = trim($dateStr);
   if ($dateStr === '') return [0, 0];

   if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr)) {
      $y = (int)substr($dateStr, 0, 4);
      $m = (int)substr($dateStr, 5, 2);
      $d = (int)substr($dateStr, 8, 2);
      if (checkdate($m, $d, $y)) return [$m, $d];
      return [0, 0];
   }

   if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $dateStr)) {
      $d = (int)substr($dateStr, 0, 2);
      $m = (int)substr($dateStr, 3, 2);
      $y = (int)substr($dateStr, 6, 4);
      if (checkdate($m, $d, $y)) return [$m, $d];
      return [0, 0];
   }

   return [0, 0];
}

function mdToInt(string $md): int {
   $md = trim($md);
   if (!preg_match('/^\d{2}\/\d{2}$/', $md)) return 0;
   $d = (int)substr($md, 0, 2);
   $m = (int)substr($md, 3, 2);
   return ($m * 100) + $d;
}

function inRange(int $value, int $start, int $end): bool {
   if ($start <= $end) return ($value >= $start && $value <= $end);
   return ($value >= $start || $value <= $end);
}

$data_nascimento = $_POST['data_nascimento'] ?? '';
[$bm, $bd] = parseBirthDate($data_nascimento);
$birthInt = ($bm * 100) + $bd;

$signoEncontrado = null;

if ($birthInt > 0) {
   $signos = simplexml_load_file("signos.xml");
   if ($signos !== false) {
      foreach ($signos->signo as $signo) {
         $ini = mdToInt((string)$signo->dataInicio);
         $fim = mdToInt((string)$signo->dataFim);
         if ($ini > 0 && $fim > 0 && inRange($birthInt, $ini, $fim)) {
            $signoEncontrado = $signo;
            break;
         }
      }
   }
}

?>

<div class="page-wrap">
   <div class="card card-app">
      <div class="hero">
         <h1>Resultado</h1>
         <p>Signo identificado a partir da data informada.</p>
      </div>

      <div class="content">
         <?php if ($birthInt === 0): ?>
            <div class="alert alert-danger mb-0">
               Data inválida. Volte e informe uma data de nascimento válida.
            </div>
            <div class="footer-link">
               <a class="btn btn-outline-secondary" href="index.php">Voltar</a>
            </div>

         <?php elseif ($signoEncontrado === null): ?>
            <div class="alert alert-warning mb-0">
               Não foi possível identificar o signo. Verifique o arquivo <strong>signos.xml</strong>.
            </div>
            <div class="footer-link">
               <a class="btn btn-outline-secondary" href="index.php">Voltar</a>
            </div>

         <?php else: ?>
            <span class="badge-sign">
               Período: <?php echo htmlspecialchars((string)$signoEncontrado->dataInicio); ?> a <?php echo htmlspecialchars((string)$signoEncontrado->dataFim); ?>
            </span>

            <div class="sign-title">
               <?php echo htmlspecialchars((string)$signoEncontrado->signoNome); ?>
            </div>

            <div class="sign-desc">
               <?php echo nl2br(htmlspecialchars((string)$signoEncontrado->descricao)); ?>
            </div>

            <div class="footer-link">
               <a class="btn btn-outline-secondary" href="index.php">Voltar</a>
               <span class="small-muted">Data informada: <?php echo htmlspecialchars($data_nascimento); ?></span>
            </div>
         <?php endif; ?>
      </div>
   </div>
</div>

</body>
</html>