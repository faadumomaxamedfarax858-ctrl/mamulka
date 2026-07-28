document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('darkToggle');
  if (toggle) {
    toggle.addEventListener('click', () => {
      document.body.classList.toggle('dark-mode');
      localStorage.setItem('ndm-dark', document.body.classList.contains('dark-mode') ? '1' : '0');
    });
  }

  const saved = localStorage.getItem('ndm-dark');
  if (saved === '1') document.body.classList.add('dark-mode');

  if (window.location.pathname.includes('article')) {
    loadArticle();
  }

  if (document.getElementById('newsletterForm')) {
    document.getElementById('newsletterForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const email = document.getElementById('newsletterEmail').value;
      const name = document.getElementById('newsletterName').value || 'Subscriber';
      const res = await fetch('../backend/api/subscribers.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ email, name }) });
      const data = await res.json();
      showToast(data.message || 'Subscribed');
    });
  }

  if (document.getElementById('commentForm')) {
    document.getElementById('commentForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const articleId = document.getElementById('commentForm').dataset.articleId;
      const formData = new FormData(document.getElementById('commentForm'));
      const payload = Object.fromEntries(formData.entries());
      payload.article_id = articleId;
      const res = await fetch('../backend/api/comments.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
      const data = await res.json();
      showToast(data.message || 'Comment posted');
    });
  }
});

async function loadArticle() {
  const params = new URLSearchParams(window.location.search);
  const id = params.get('id');
  if (!id) return;
  const res = await fetch(`../backend/api/articles.php?id=${id}`);
  const data = await res.json();
  const article = data.data;
  if (!article) return;
  document.getElementById('articleTitle').innerText = article.title;
  document.getElementById('articleContent').innerHTML = article.content;
  document.getElementById('articleMeta').innerText = `${article.category_name || 'News'} • ${article.author_name || 'Nawaal'} • ${article.published_at || ''}`;
}

function showToast(message) {
  const container = document.getElementById('toastContainer') || createToastContainer();
  const toast = document.createElement('div');
  toast.className = 'toast alert alert-success';
  toast.innerText = message;
  container.appendChild(toast);
  setTimeout(() => toast.remove(), 2500);
}

function createToastContainer() {
  const div = document.createElement('div');
  div.id = 'toastContainer';
  div.className = 'toast';
  document.body.appendChild(div);
  return div;
}
