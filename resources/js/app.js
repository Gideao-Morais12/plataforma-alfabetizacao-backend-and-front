// resources/js/app.js
import './bootstrap';  // ← bootstrap.js já cria o window.Echo com Reverb
import './monitor';    // ← monitor.js usa esse window.Echo

// REMOVE tudo o resto que estava aqui (socket.io, Echo duplicado, etc.)