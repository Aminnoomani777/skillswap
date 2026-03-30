(function () {
  function applyNavState(user) {
    var guest = document.querySelectorAll('.nav-auth-guest');
    var userEls = document.querySelectorAll('.nav-auth-user');
    var names = document.querySelectorAll('.nav-user-name');

    guest.forEach(function (el) {
      el.classList.toggle('hidden', !!user);
    });
    userEls.forEach(function (el) {
      el.classList.toggle('hidden', !user);
    });
    names.forEach(function (el) {
      el.textContent = user ? user.username : '';
      if (el && el.tagName && el.tagName.toLowerCase() === 'a') {
        el.href = user ? ('profile.html?user_id=' + encodeURIComponent(String(user.id))) : 'auth.html';
      } else if (el) {
        el.dataset.userId = user ? String(user.id) : '';
      }
    });
  }

  function bindLogout() {
    document.querySelectorAll('.nav-logout').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        fetch('api/logout.php', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { Accept: 'application/json' },
        })
          .then(function () {
            applyNavState(null);
            window.location.href = 'index.html';
          })
          .catch(function () {
            window.location.href = 'index.html';
          });
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    bindLogout();

    fetch('api/me.php', {
      credentials: 'same-origin',
      headers: { Accept: 'application/json' },
    })
      .then(function (r) {
        return r.json();
      })
      .then(function (data) {
        if (data.success && data.data && data.data.user) {
          applyNavState(data.data.user);
        } else {
          applyNavState(null);
        }
      })
      .catch(function () {
        applyNavState(null);
      });
  });
})();
