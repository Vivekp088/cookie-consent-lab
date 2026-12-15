import { decision } from './policy.js';

const byId = id => document.getElementById('vpcl-' + id);
const root = document.getElementById('vpcl');
if (root) {
  const map = JSON.parse(root.dataset.map);
  const version = root.dataset.version;
  const key = 'vpcl:' + location.host + ':' + version;
  const edit = byId('edit'), panel = byId('panel');
  const analytics = byId('analytics'), marketing = byId('marketing');
  let choices = {analytics:false, marketing:false};
  let remembered = false;
  try {
    const saved = JSON.parse(localStorage.getItem(key));
    if (typeof saved?.analytics === 'boolean' && typeof saved?.marketing === 'boolean') {
      choices = saved;
      remembered = true;
    }
  } catch {}
  function allowed(name) {
    return Object.hasOwn(map, name) && decision(map[name], choices) === 'Allow';
  }
  function render(open) {
    analytics.checked = choices.analytics;
    marketing.checked = choices.marketing;
    edit.hidden = open;
    panel.hidden = !open;
  }
  function notify() {
    window.dispatchEvent(new CustomEvent('vpcl:change', {detail:{...choices}}));
  }
  function save() {
    choices = {analytics:analytics.checked, marketing:marketing.checked};
    try {
      localStorage.setItem(key, JSON.stringify(choices));
      byId('status').textContent = '';
    } catch {
      byId('status').textContent = 'Storage unavailable. These choices apply to this page only.';
    }
    render(false);
    edit.focus();
    notify();
  }
  edit.onclick = () => { render(true); analytics.focus(); };
  byId('save').onclick = save;
  byId('reject').onclick = () => {analytics.checked = marketing.checked = false; save();};
  window.vpCookieAllowed = allowed;
  render(!remembered);
  notify();
}
