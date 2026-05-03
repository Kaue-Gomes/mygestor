// redirectWithId.js

// Função para obter o valor de um parâmetro da URL
function getParam(name) {
    const url = new URL(window.location.href);
    return url.searchParams.get(name);
  }
  
  // Obter o ID criptografado da URL
  const encryptedId = getParam('id');
  
  // Se houver ID, aplicar em todos os links da sidebar
  if (encryptedId) {
    document.querySelectorAll('.sidebar-item a').forEach(link => {
      const href = link.getAttribute('href');
      // Ignora links que já têm parâmetros ou âncoras
      if (!href.includes('?') && !href.startsWith('http')) {
        link.setAttribute('href', `${href}?id=${encodeURIComponent(encryptedId)}`);
      }
    });
  }
  
