const $ = (s) => document.querySelector(s);
const KEY = "ustp-feedback";
const form = $("#surveyForm");
const notice = $("#notice");

let submissions = [];
try {
  const saved = JSON.parse(localStorage.getItem(KEY));
  if (Array.isArray(saved)) submissions = saved;
} catch {}

function save() {
  try { localStorage.setItem(KEY, JSON.stringify(submissions)); return true; }
  catch { return false; }
}

const average = (list) => list.reduce((sum, e) => sum + e.rating, 0) / list.length;

function el(tag, text, className) {
  const node = document.createElement(tag);
  node.textContent = text;
  if (className) node.className = className;
  return node;
}

function render() {
  const n = submissions.length;
  $("#count").textContent = n;
  $("#average").textContent = n ? average(submissions).toFixed(1) + " / 5" : "—";
  $("#latest").textContent = n ? submissions[n - 1].department : "—";

  $("#rows").replaceChildren(...submissions.map((e) => {
    const row = document.createElement("tr");
    row.append(...[e.date, e.department, e.service, e.rating, e.comments].map((v) => el("td", v)));
    return row;
  }));

  const offices = [...new Set(submissions.map((e) => e.department))];
  $("#bars").replaceChildren(...offices.map((office) => {
    const list = submissions.filter((e) => e.department === office);
    const item = el("div", `${office}: ${average(list).toFixed(1)} / 5 (${list.length})`, "bar");
    const fill = document.createElement("i");
    fill.style.width = `${average(list) * 20}%`;
    item.append(fill);
    return item;
  }));
  if (!n) $("#bars").append(el("p", "No ratings yet. Submit the survey to see them here."));
}

function show(view) {
  document.querySelectorAll(".view").forEach((s) => (s.hidden = s.id !== view));
  document.querySelectorAll("nav button").forEach((b) => b.classList.toggle("active", b.dataset.view === view));
}

document.querySelectorAll("nav button").forEach((b) => b.addEventListener("click", () => show(b.dataset.view)));

form.addEventListener("submit", (event) => {
  event.preventDefault();
  const selected = $('input[name="rating"]:checked');
  const service = $("#service").value.trim();
  if (!selected || !service) {
    notice.textContent = "Enter the service and choose a rating.";
    return;
  }
  submissions.push({
    date: new Date().toLocaleDateString(),
    department: $("#department").value,
    service,
    rating: Number(selected.value),
    comments: $("#comments").value.trim(),
  });
  notice.textContent = save()
    ? "Thank you! Your feedback was saved in this browser."
    : "Recorded, but this browser blocked saving. It will be lost on refresh.";
  form.reset();
  render();
});

$("#export").addEventListener("click", () => {
  // Leading =+-@ would be run as a formula by spreadsheets
  const cell = (v) => `"${String(v).replace(/^[=+\-@\t\r]/, "'$&").replace(/"/g, '""')}"`;
  const rows = [["Date", "Office", "Service", "Rating", "Comments"],
    ...submissions.map((e) => [e.date, e.department, e.service, e.rating, e.comments])];
  const blob = new Blob(["\ufeff" + rows.map((r) => r.map(cell).join(",")).join("\r\n")], { type: "text/csv" });
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = "feedback.csv";
  link.click();
  URL.revokeObjectURL(link.href);
});

$("#clear").addEventListener("click", () => {
  if (!confirm("Delete all saved records in this browser?")) return;
  submissions = [];
  save();
  render();
});

render();
show("survey");

for (let i = 0; i < 18; i++) {
  const dot = el("span", "", "dot");
  const size = 4 + Math.random() * 7;
  dot.style.cssText = `left:${Math.random() * 100}%;width:${size}px;height:${size}px;animation-duration:${5 + Math.random() * 7}s;animation-delay:-${Math.random() * 8}s`;
  $(".welcome").append(dot);
}
