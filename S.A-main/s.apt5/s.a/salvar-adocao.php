<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require "conexao.php";

// CORREÇÃO: Captura o nome do pet vindo do formulário via POST
$nome_pet = $_POST['nome_pet'] ?? '';
$especie  = 'Cachorro'; // Define espécie padrão, ou mude se tiver essa informação no form

if (!empty($nome_pet)) {
    // 1. Define o usuário logado ou cria/busca o correspondente
    if (isset($_SESSION['id_usuario'])) {
        $id_usuario_valido = $_SESSION['id_usuario'];
    } else {
        $id_usuario_valido = $pdo->query("SELECT id_usuario FROM usuario LIMIT 1")->fetchColumn() ?: 1;
    }

    // 2. Insere o animal na tabela privada de pets do usuário
    $especie_completa = $especie . " (" . $nome_pet . ")";
    $sql_novo_pet = "INSERT INTO pet (id_usuario, especie, foto_pet) VALUES (:id_usuario, :especie, '')";
    $stmt_pet = $pdo->prepare($sql_novo_pet);
    $stmt_pet->execute([
        ':id_usuario' => $id_usuario_valido,
        ':especie'    => $especie_completa
    ]);
    $id_pet_recem_criado = $pdo->lastInsertId();

    // 3. Busca o ID do veterinário padrão
    $id_vet_valido = $pdo->query("SELECT id_vet FROM veterinario LIMIT 1")->fetchColumn() ?: 1;

    // 4. GRAVA O NOME DO PET EM MINÚSCULO NA DESCRIÇÃO (Isso ativa o in_array do adocao.php e some com o card!)
    $sql_consulta = "INSERT INTO consulta (id_pet, id_vet, id_usuario, local, data, hora, descricao) 
                     VALUES (?, ?, ?, 'Clinica', CURDATE(), CURTIME(), ?)";
    $stmt_cons = $pdo->prepare($sql_consulta);
$stmt_cons->execute([
    $id_pet_recem_criado, 
    $id_vet_valido, 
    $id_usuario_valido, 
    "Adoção: " . mb_strtolower($nome_pet) // Agora salva 'Adoção: mia'
]);


}

echo "<script>
    alert('Parabéns! Você adotou o pet " . htmlspecialchars($nome_pet) . " com sucesso!');
    window.location.href = 'adocao.php'; // Redireciona para o painel de adoção e esconde o pet
</script>";
?>
