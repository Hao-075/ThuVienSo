(function () {
    function openModal(id) {
        var el = document.getElementById(id);
        if (el) { el.classList.remove("hidden"); el.classList.add("flex"); }
    }
    function closeModal(el) {
        el.classList.add("hidden");
        el.classList.remove("flex");
    }

    document.addEventListener("click", function (ev) {
        var opener = ev.target.closest("[data-modal-open]");
        if (opener) {
            var modal = document.getElementById(opener.dataset.modalOpen);
            if (modal) {
                Object.keys(opener.dataset).forEach(function (key) {
                    if (key.indexOf("fill") === 0) {
                        var target = modal.querySelector("[data-target='" + key.slice(4).toLowerCase() + "']");
                        if (target) {
                            if ("value" in target) { target.value = opener.dataset[key]; }
                            else { target.textContent = opener.dataset[key]; }
                        }
                    }
                });
                openModal(opener.dataset.modalOpen);
            }
            return;
        }
        var closer = ev.target.closest("[data-modal-close]");
        if (closer) { closeModal(closer.closest(".modal")); return; }
        if (ev.target.classList && ev.target.classList.contains("modal")) { closeModal(ev.target); }
    });

    document.addEventListener("keydown", function (ev) {
        if (ev.key === "Escape") {
            document.querySelectorAll(".modal.flex").forEach(closeModal);
        }
    });

    var pendingForm = null;
    document.addEventListener("submit", function (ev) {
        var form = ev.target;
        if (form.dataset.confirm && !form.dataset.confirmed) {
            ev.preventDefault();
            pendingForm = form;
            var msg = document.getElementById("confirm-message");
            var ok = document.getElementById("confirm-ok");
            msg.textContent = form.dataset.confirm;
            ok.textContent = form.dataset.confirmOk || "Đồng ý";
            openModal("confirm-modal");
        }
    });
    var confirmOk = document.getElementById("confirm-ok");
    if (confirmOk) {
        confirmOk.addEventListener("click", function () {
            if (pendingForm) {
                pendingForm.dataset.confirmed = "1";
                pendingForm.submit();
            }
        });
    }

    var toast = document.getElementById("toast");
    if (toast) {
        setTimeout(function () { toast.classList.add("opacity-0"); }, 4500);
        setTimeout(function () { toast.remove(); }, 5200);
    }
})();
