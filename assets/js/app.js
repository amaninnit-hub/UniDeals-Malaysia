const filterBtns = document.querySelectorAll('.filter-btn');
const dealCards = document.querySelectorAll('.deal-card');

function saveDeal(dealId, btn) {
  fetch(BASE_PATH + '/save-deal.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ deal_id: dealId })
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'saved') {
      btn.classList.add('saved');
    } else if (data.status === 'removed') {
      btn.classList.remove('saved');
    } else if (data.status === 'login') {
      window.location.href = BASE_PATH + '/login.php';
    }
  });
}