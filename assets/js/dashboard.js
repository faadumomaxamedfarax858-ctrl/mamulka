document.addEventListener('DOMContentLoaded', async () => {
  const stats = document.getElementById('stats');
  if (stats) {
    const res = await fetch('../backend/api/analytics.php');
    const data = await res.json();
    if (data.success) {
      const values = data.data;
      stats.innerHTML = `
        <div class="col-md-3"><div class="dashboard-card"><h6>Total Articles</h6><h3>${values.articles}</h3></div></div>
        <div class="col-md-3"><div class="dashboard-card"><h6>Published Articles</h6><h3>${values.published}</h3></div></div>
        <div class="col-md-3"><div class="dashboard-card"><h6>Total Comments</h6><h3>${values.comments}</h3></div></div>
        <div class="col-md-3"><div class="dashboard-card"><h6>Subscribers</h6><h3>${values.subscribers}</h3></div></div>
      `;
    }
  }

  const articleList = document.getElementById('articleList');
  if (articleList) {
    const res = await fetch('../backend/api/articles.php');
    const data = await res.json();
    if (data.success) {
      articleList.innerHTML = data.data.slice(0, 8).map(article => `
        <tr><td>${article.title}</td><td>${article.category_name || ''}</td><td>${article.status}</td><td>${article.views}</td></tr>
      `).join('');
    }
  }
});
