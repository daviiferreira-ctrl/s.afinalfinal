<?php
require "conexao.php";

$consultas = []; 

try {
    // Busca os agendamentos médicos escondendo as adoções estáticas de forma simplificada
        // Busca os agendamentos médicos escondendo as adoções de forma definitiva
    $sql = "SELECT c.data, c.hora, c.local, c.descricao, p.especie, p.foto_pet, u.nome AS responsavel_nome
            FROM consulta c
            LEFT JOIN pet p ON c.id_pet = p.id_pet
            LEFT JOIN usuario u ON p.id_usuario = u.id_usuario
            WHERE (c.descricao NOT LIKE '%Adoção%' AND c.descricao NOT LIKE '%Adotado%')
              AND LOWER(c.descricao) NOT IN ('mia', 'thor', 'pipoca', 'bolinha', 'pompom', 'mel', 'algodão', 'max', 'luna', 'fred')
              OR c.descricao IS NULL
            ORDER BY c.data DESC, c.hora DESC";


            
    $stmt = $pdo->query($sql);
    $consultas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $consultas = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>VetKet - Consultas Agendadas</title>
    <link rel="stylesheet" href="css/stylecopy.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">Nossa clínica Vetket</div>
            <ul class="menu">
                <li><a href="base.html">Início</a></li>
                <li><a href="agendamento.php">Agendamento</a></li>
                <li><a href="listar.php">Consultas</a></li>
                <li><a href="adocao.php">Adotar</a></li>
                <li><a href="sobre.html">Sobre</a></li>
                <li><a href="login.php">Sair</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section style="width: 100%; box-sizing: border-box; padding: 0 20px;">
            <h2 style="text-align: center; margin-bottom: 30px; color: #5cb3a0;">Consultas Agendadas</h2>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="col-data">Data</th>
                        <th class="col-horario">Horário</th>
                        <th class="col-pet">Pet (Espécie)</th>
                        <th class="col-responsavel">Responsável</th>
                        <th class="col-local">Local</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($consultas)): ?>
                        <?php foreach ($consultas as $con) { 
                            $especie_texto = !empty($con['especie']) ? $con['especie'] : 'Não informada';
                            $foto_nome = $con['foto_pet'] ?? null;
                            $caminho_final = null;

                            if (!empty($foto_nome)) {
                                if (file_exists("uploads/" . $foto_nome)) {
                                    $caminho_final = "uploads/" . $foto_nome;
                                } elseif (file_exists("img/" . $foto_nome)) {
                                    $caminho_final = "img/" . $foto_nome;
                                }
                            }
                        ?>
                            <tr>
                                <td class="col-data"><?php echo date('d/m', strtotime($con['data'])); ?></td>
                                <td class="col-horario"><?php echo date('H:i', strtotime($con['hora'])); ?></td>
                                <td class="col-pet">
                                    <div class="pet-mini-container">
                                        <?php if ($caminho_final !== null) { ?>
                                            <img src="<?php echo $caminho_final; ?>" class="pet-foto-renderizada" alt="Foto do Pet">
                                        <?php } else { ?>
                                            <span class="pet-foto-placeholder">🐾</span>
                                        <?php } ?>
                                        
                                        <span><?php echo htmlspecialchars($especie_texto); ?></span>
                                    </div>
                                </td>
                                <td class="col-responsavel"><?php echo htmlspecialchars($con['responsavel_nome'] ?? 'Não informado'); ?></td>
                                <td class="col-local"><?php echo htmlspecialchars($con['local']); ?></td>
                            </tr>
                        <?php } ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 20px; color: #64748b;">
                                Nenhuma consulta médica agendada no momento. 🐾
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 VetKet - Todos os direitos reservados.</p>
    </footer>

</body>
</html>
