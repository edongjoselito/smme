(() => {
  "use strict";

  // Ask before deleting. Only the dialog's own Delete button sets `approved`.
  const dialog = document.querySelector("#confirm");
  let pending = null;
  let approved = null;
  document.querySelectorAll("form[data-confirm]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      if (!dialog?.showModal || form === approved) return;
      event.preventDefault();
      pending = form;
      dialog.querySelector("#confirm-title").textContent = form.dataset.confirm;
      dialog.querySelector("#confirm-text").textContent = form.dataset.confirmText;
      dialog.showModal();
      dialog.querySelector("[data-confirm-no]").focus();
    });
  });
  dialog?.querySelector("[data-confirm-yes]").addEventListener("click", () => {
    approved = pending;
    approved?.requestSubmit();
    approved = null;
  });
  dialog?.querySelector("[data-confirm-no]").addEventListener("click", () => dialog.close());

  // Filter the list while typing.
  const search = document.querySelector("#faq-search");
  search?.addEventListener("input", () => {
    const query = search.value.trim().toLowerCase();
    let matches = 0;
    document.querySelectorAll(".group").forEach((group) => {
      let shown = 0;
      group.querySelectorAll(".row").forEach((row) => {
        const text = row.querySelector(".row__body").textContent.toLowerCase();
        row.hidden = query !== "" && !text.includes(query);
        if (!row.hidden) shown += 1;
      });
      group.hidden = query !== "" && shown === 0;
      matches += shown;
    });
    document.querySelector("#no-match").hidden = query === "" || matches > 0;
  });

  // Formatting buttons for the answer box.
  const answer = document.querySelector("#answer");
  const tools = document.querySelector(".editor__tools");
  if (answer && tools) {
    tools.hidden = false;

    // Replace the selection, then select part of what was inserted.
    const replace = (text, from, to) => {
      const start = answer.selectionStart;
      answer.setRangeText(text, start, answer.selectionEnd, "end");
      answer.focus();
      answer.setSelectionRange(start + from, start + to);
      answer.dispatchEvent(new Event("input", { bubbles: true }));
    };

    const formats = {
      bold: (picked) => { const t = picked || "bold text"; replace(`**${t}**`, 2, 2 + t.length); },
      italic: (picked) => { const t = picked || "italic text"; replace(`*${t}*`, 1, 1 + t.length); },
      link: (picked) => {
        const t = picked || "link text";
        const url = "https://";
        replace(`[${t}](${url})`, t.length + 3, t.length + 3 + url.length);
      },
      list: (picked) => {
        const lead = answer.selectionStart === 0 || answer.value[answer.selectionStart - 1] === "\n" ? "" : "\n";
        const t = lead + (picked || "First item").split("\n").map((line) => `- ${line}`).join("\n");
        replace(t, t.length, t.length);
      },
    };

    tools.addEventListener("click", (event) => {
      const button = event.target.closest("[data-format]");
      if (button) formats[button.dataset.format](answer.value.slice(answer.selectionStart, answer.selectionEnd));
    });
  }

  // Warn before leaving a form with unsaved changes.
  const guarded = document.querySelector("form[data-guard]");
  let dirty = false;
  guarded?.addEventListener("input", () => { dirty = true; });
  window.addEventListener("beforeunload", (event) => { if (dirty) event.preventDefault(); });

  // Block double submits, and let the page leave without the warning.
  document.querySelectorAll("form").forEach((form) => {
    form.addEventListener("submit", (event) => {
      if (event.defaultPrevented) return;
      if (form.dataset.sent) { event.preventDefault(); return; }
      form.dataset.sent = "1";
      dirty = false;
      form.querySelector(".btn[type=submit]")?.setAttribute("aria-disabled", "true");
    });
  });
  // Coming back with the Back button restores the page as it was left.
  window.addEventListener("pageshow", () => {
    document.querySelectorAll("form[data-sent]").forEach((form) => {
      delete form.dataset.sent;
      form.querySelector(".btn[type=submit]")?.removeAttribute("aria-disabled");
    });
  });
})();
