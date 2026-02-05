<?php

session_start();
ob_start();

include_once ('conexao/conexao.php');
include_once ('config/seguranca.php');

//Inclui o head
include_once './include/head.php';

?>
<title>Cadastro</title>
</head>
<?php

//Inclui o menu
include_once './include/menu.php';
 //echo "Página cadastro.";
?>
<div class="container">
	<h2>Página de cadastro</h2>
</div>
	

<?php
//Inclui o footer
include_once './include/footer.php';
?>