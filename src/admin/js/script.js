// Doces Lilás — script.js (Login)
document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const username = document.getElementById("username").value.trim();
  const password = document.getElementById("password").value;

  // Carrega lista de usuários cadastrados em cadastro.html
  const usuarios = JSON.parse(localStorage.getItem("doces_usuarios") || "[]");

  // Verifica credenciais (login pelo e-mail ou pelo nome)
  const encontrado = usuarios.find(function (u) {
    return (u.email === username || u.nome === username) && u.senha === password;
  });

  if (!encontrado) {
    alert("Usuário ou senha incorretos. Verifique seus dados ou cadastre-se.");
    return;
  }

  alert("Bem-vindo, " + encontrado.nome + "! Login realizado com sucesso.");
  window.location.href = "../ecommerce/index.html";
});