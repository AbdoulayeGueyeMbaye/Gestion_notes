<?php
function getAppreciationPHP($avg) {
    if ($avg >= 16) return ['label' => 'Très bien', 'cls' => ''];
    if ($avg >= 14) return ['label' => 'Bien', 'cls' => ''];
    if ($avg >= 12) return ['label' => 'Assez bien', 'cls' => ''];
    if ($avg >= 10) return ['label' => 'Passable', 'cls' => 'mid'];
    return ['label' => 'Insuffisant', 'cls' => 'low'];
}

$totalSum = 0;
foreach ($studentsData as $s) {
    $totalSum += ($s['d1'] + $s['d2'] + $s['comp']) / 3;
}
$classAvg =!empty($studentsData)? round($totalSum / count($studentsData), 2) : 0.00;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Saisie des notes — Groupe Scolaire Al Amal</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#F7F7F4; --card:#FFFFFF; --border:#E6E6E1; --border-soft:#EDEDE9; --ink:#151915;
    --ink-soft:#5B6560; --grey:#8A8F8A; --green:#2E6B4E; --green-dark:#20503A;
    --green-bg:#E7F3EB; --shadow: 0 1px 2px rgba(20,25,20,0.04), 0 8px 24px -12px rgba(20,25,20,0.10);
  }
  *{box-sizing:border-box;} html,body{margin:0;padding:0;}
  body{ background:var(--bg); color:var(--ink); font-family:'Plus Jakarta Sans', sans-serif; -webkit-font-smoothing:antialiased; min-height:100vh; }
 .page{max-width:1360px;margin:0 auto;padding:0 40px 64px;}
  header.topbar{ display:flex;align-items:center;justify-content:space-between; padding:22px 40px; border-bottom:1px solid var(--border); background:var(--bg); }
 .brand{font-size:13px;font-weight:800;letter-spacing:.09em;color:var(--ink-soft);}
 .top-right{display:flex;align-items:center;gap:18px;}
 .year-pill{display:flex;align-items:center;gap:7px;padding:7px 14px;border-radius:999px;background:var(--card);border:1px solid var(--border);font-size:13px;font-weight:600;color:var(--ink);}
 .dot{width:7px;height:7px;border-radius:50%;background:var(--green);display:inline-block;}
 .user{display:flex;align-items:center;gap:10px;}
 .avatar-user{width:38px;height:38px;border-radius:50%;background:var(--green-bg);color:var(--green-dark);font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center;}
 .user-meta{line-height:1.25;}.user-name{font-size:13.5px;font-weight:700;color:var(--ink);}.user-role{font-size:12px;color:var(--grey);}
 .hero{display:flex;align-items:flex-start;justify-content:space-between;padding:44px 0 30px;flex-wrap:wrap;gap:20px;}
 .eyebrow{font-size:12.5px;font-weight:800;letter-spacing:.14em;color:var(--green);margin-bottom:10px;}
  h1.title{font-family:'Baloo 2', sans-serif;font-size:46px;line-height:1;font-weight:800;margin:0 0 12px;color:var(--ink);}
 .subtitle{font-size:15.5px;color:var(--ink-soft);max-width:520px;line-height:1.5;}
 .hero-actions{display:flex;gap:12px;flex-shrink:0;padding-top:6px;}
 .btn{display:flex;align-items:center;gap:8px;font-family:inherit;font-size:14px;font-weight:700;padding:13px 20px;border-radius:12px;cursor:pointer;border:1px solid transparent;white-space:nowrap;}
 .btn-primary{background:var(--green-dark);color:#fff;box-shadow:var(--shadow);}
 .btn-validate{background:var(--green);color:#fff;}
 .filters-card{background:var(--card);border:1px solid var(--border);border-radius:18px;box-shadow:var(--shadow);padding:26px 28px;display:flex;align-items:flex-end;gap:22px;flex-wrap:wrap;}
 .field{display:flex;flex-direction:column;gap:9px;min-width:180px;flex:1 1 180px;}
 .field label{font-size:13.5px;font-weight:700;color:var(--ink);}
 .select-wrap{position:relative;}.select-wrap svg{position:absolute;right:14px;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--grey);pointer-events:none;}
  select{appearance:none;width:100%;font-family:inherit;font-size:15px;font-weight:600;color:var(--ink);background:var(--card);border:1px solid var(--border);border-radius:12px;padding:13px 38px 13px 15px;cursor:pointer;}
 .validate-field{flex:0 0 auto;min-width:150px;}.validate-field label{visibility:hidden;}.btn-validate{width:100%;justify-content:center;}
 .divider{width:1px;align-self:stretch;background:var(--border);margin:0 2px;}
 .stat{display:flex;flex-direction:column;gap:6px;padding-bottom:2px;}.stat-label{font-size:13px;color:var(--ink-soft);font-weight:600;}.stat-value{font-size:30px;font-weight:800;color:var(--green);}.stat-value span{font-size:15px;font-weight:700;color:var(--grey);}
 .alert-box{margin-top:20px;padding:16px 20px;border-radius:14px;background:#FDF3F3;border:1px solid #F8CECE;color:#922B2B;font-size:14.5px;font-weight:700;display:flex;align-items:center;gap:12px;}
 .success-box{margin-top:20px;padding:16px 20px;border-radius:14px;background:var(--green-bg);border:1px solid #BFE0CC;color:var(--green-dark);font-size:14.5px;font-weight:700;display:flex;align-items:center;gap:12px;}
 .table-card{margin-top:26px;background:var(--card);border:1px solid var(--border);border-radius:18px;box-shadow:var(--shadow);overflow:hidden;}
  table{width:100%;border-collapse:collapse;}
  thead th{text-align:left;font-size:11.5px;font-weight:800;letter-spacing:.08em;color:var(--grey);text-transform:uppercase;padding:18px 22px;border-bottom:1px solid var(--border);background:#FCFCFB;}
  tbody td{padding:14px 22px;border-bottom:1px solid var(--border-soft);vertical-align:middle;}
  tbody tr:hover{background:#FBFCFA;}
 .eleve-cell{display:flex;align-items:center;gap:12px;}
 .avatar{width:38px;height:38px;border-radius:50%;background:var(--green-bg);color:var(--green-dark);font-weight:800;font-size:12.5px;flex-shrink:0;display:flex;align-items:center;justify-content:center;}
 .eleve-name{font-weight:700;font-size:14.5px;color:var(--ink);}.eleve-id{font-size:12.5px;color:var(--grey);}
 .grade-input{width:64px;text-align:center;font-family:inherit;font-weight:700;font-size:14.5px;color:var(--ink);background:var(--card);border:1px solid var(--border);border-radius:99px;padding:9px 6px;}
 .grade-input.comp{background:var(--green-bg);border-color:#CFE7DA;}
 .moyenne-val{font-weight:800;font-size:16px;color:var(--green);}
 .pill{display:inline-flex;align-items:center;gap:7px;background:var(--green-bg);color:var(--green-dark);font-size:13px;font-weight:700;padding:7px 13px;border-radius:999px;}
 .pill.pdot{width:6px;height:6px;border-radius:50%;background:var(--green);}.pill.low{background:#FBECEC;color:#A83232;}.pill.low.pdot{background:#C24444;}.pill.mid{background:#FBF3E4;color:#946A0E;}.pill.mid.pdot{background:#C7940E;}
</style>
</head>
<body>

<header class="topbar">
  <div class="brand">GROUPE SCOLAIRE AL AMAL</div>
  <div class="top-right">
    <div class="year-pill"><span class="dot"></span><?= htmlspecialchars($anneeActive['libelle']?? '2025–2026')?></div>
    <div class="user"><div class="avatar-user">FS</div><div class="user-meta"><div class="user-name">Fatou Sall</div><div class="user-role">Direction d'établissement</div></div></div>
  </div>
</header>

<div class="page">
  <form method="POST" action="/note/save" id="saveForm">
    <input type="hidden" name="classe_id" value="<?= $selectedClasseId?>">
    <input type="hidden" name="matiere_id" value="<?= $selectedMatiereId?>">
    <input type="hidden" name="periode_id" value="<?= $selectedPeriodeId?>">
    <div class="hero">
      <div><div class="eyebrow">PÉDAGOGIE</div><h1 class="title">Saisie des notes</h1><p class="subtitle">Une grille simple, rapide et contrôlée. Les moyennes sont recalculées instantanément.</p></div>
      <div class="hero-actions">
        <?php if (!$errorMessage &&!empty($studentsData)):?>
          <button type="submit" class="btn btn-primary"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg> Enregistrer les notes</button>
        <?php endif;?>
      </div>
    </div>
  </form>

  <form method="GET" action="/note" class="filters-card">
    <div class="field">
      <label>Classe</label>
      <div class="select-wrap">
        <select name="classe_id">
          <?php foreach ($classes as $c):?><option value="<?= $c['id']?>" <?= $c['id'] == $selectedClasseId? 'selected' : ''?>><?= htmlspecialchars($c['nom'])?></option><?php endforeach;?>
        </select><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
      </div>
    </div>
    <div class="field">
      <label>Matière</label>
      <div class="select-wrap">
        <select name="matiere_id">
          <?php foreach ($matieres as $m):?><option value="<?= $m['id']?>" <?= $m['id'] == $selectedMatiereId? 'selected' : ''?>><?= htmlspecialchars($m['nom'])?></option><?php endforeach;?>
        </select><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
      </div>
    </div>
    <div class="field">
      <label>Période</label>
      <div class="select-wrap">
        <select name="periode_id">
          <?php foreach ($periodes as $p):?><option value="<?= $p['id']?>" <?= $p['id'] == $selectedPeriodeId? 'selected' : ''?>><?= htmlspecialchars($p['libelle'])?></option><?php endforeach;?>
        </select><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
      </div>
    </div> <!-- CETTE BALISE MANQUAIT CHEZ TOI -->

    <div class="field validate-field">
      <label>&nbsp;</label>
      <button class="btn btn-validate" type="submit">Valider</button>
    </div>
    <div class="divider"></div>
    <div class="stat"><div class="stat-label">Moyenne de classe</div><div class="stat-value"><?= sprintf("%.2f", $classAvg)?><span>/20</span></div></div>
  </form>

  <?php if ($successMessage):?><div class="success-box"><?= htmlspecialchars($successMessage)?></div><?php endif;?>
  <?php if ($errorMessage):?><div class="alert-box"><?= htmlspecialchars($errorMessage)?></div><?php endif;?>

  <div class="table-card">
    <table>
      <thead><tr><th>Élève</th><th>Devoir 1 /20</th><th>Devoir 2 /20</th><th>Composition /20</th><th>Moyenne</th><th>Appréciation</th></tr></thead>
      <tbody>
        <?php foreach ($studentsData as $idx => $s):
          $avgStudent = ($s['d1'] + $s['d2'] + $s['comp']) / 3;
          $app = getAppreciationPHP($avgStudent);
          $initials = strtoupper(substr($s['prenom'],0,1).substr($s['nom'],0,1));
       ?>
        <tr>
          <td><div class="eleve-cell"><div style="color:var(--grey);font-weight:600;width:18px;"><?= $idx+1?></div><div class="avatar"><?= $initials?></div><div><div class="eleve-name"><?= htmlspecialchars($s['prenom'].' '.$s['nom'])?></div><div class="eleve-id"><?= htmlspecialchars($s['matricule'])?></div></div></div></td>
          <td><input form="saveForm" class="grade-input" type="number" min="0" max="20" step="0.5" name="notes[<?= $s['eleve_id']?>]" value="<?= htmlspecialchars($s['d1'])?>"></td>
          <td><input form="saveForm" class="grade-input" type="number" min="0" max="20" step="0.5" name="notes[<?= $s['eleve_id']?>]" value="<?= htmlspecialchars($s['d2'])?>"></td>
          <td><input form="saveForm" class="grade-input comp" type="number" min="0" max="20" step="0.5" name="notes[<?= $s['eleve_id']?>][comp]" value="<?= htmlspecialchars($s['comp'])?>"></td>
          <td><span class="moyenne-val"><?= sprintf("%.2f", $avgStudent)?></span></td>
          <td><span class="pill <?= $app['cls']?>"><span class="pdot"></span><?= $app['label']?></span></td>
        </tr>
        <?php endforeach;?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>