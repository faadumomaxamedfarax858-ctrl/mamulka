document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('searchInput');
  if (!input) return;
  input.addEventListener('input', async (e) => {
    const query = e.target.value;
    if (!query) return;
    const res = await fetch(`../backend/api/articles.php?status=Published`);
    const data = await res.json();
    const results = data.data.filter((item) => (item.title + ' ' + (item.summary || '')).toLowerCase().includes(query.toLowerCase()));
    const container = document.getElementById('searchResults');
    if (container) {
      container.innerHTML = results.slice(0, 6).map((item) => `<div class="p-2 border-bottom"><a href="article.html?id=${item.id}">${item.title}</a></div>`).join('');
    }
  });
});
