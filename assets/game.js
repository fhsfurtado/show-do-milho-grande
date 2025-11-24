// assets/game.js

document.addEventListener('DOMContentLoaded', () => {
  let selectedValue = null;
  let selectedButton = null;

  // Pega o container principal para ler configurações (IDs, URLs)
  const gameContainer = document.getElementById('game-container');
  if (!gameContainer) return; // Não estamos na página do jogo

  const urlCheck = gameContainer.dataset.urlCheck;
  const urlLose = gameContainer.dataset.urlLose;
  const btnConfirm = document.getElementById('btn-confirm');
  const confirmArea = document.getElementById('confirm-area');

  // Função de Seleção
  window.selectOption = (btn, value) => {
    if (btnConfirm.disabled) return;

    // Limpa anteriores
    document.querySelectorAll('.option-btn').forEach(b => {
      b.classList.remove('selected', 'btn-warning');
      b.classList.add('btn-outline-light');
    });

    // Seleciona atual
    btn.classList.remove('btn-outline-light');
    btn.classList.add('selected');

    selectedValue = value;
    selectedButton = btn;

    confirmArea.classList.add('visible');
  };

  // Função de Confirmação
  window.confirmAnswer = () => {
    if (selectedValue === null) return;

    btnConfirm.disabled = true;
    btnConfirm.innerText = 'VALIDANDO...';

    // Trava cliques
    document.querySelectorAll('.option-btn').forEach(b => b.style.pointerEvents = 'none');

    fetch(urlCheck, {
      method: 'POST',
      body: JSON.stringify({ option: selectedValue })
    })
      .then(response => response.json())
      .then(data => {
        if (data.correct) {
          selectedButton.classList.add('blinking-correct');
          btnConfirm.innerText = 'CERTA RESPOSTA!';
          setTimeout(() => window.location.reload(), 3000);
        } else {
          selectedButton.classList.add('blinking-wrong');
          btnConfirm.innerText = 'VOCÊ ERROU...';
          setTimeout(() => window.location.href = urlLose, 3000);
        }
      })
      .catch(err => {
        console.error(err);
        alert('Erro ao validar resposta.');
        btnConfirm.disabled = false;
      });
  };
});