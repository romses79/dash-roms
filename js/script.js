/*
   0. CEK TEMA LANGSUNG (Eksekusi Instan Mencegah Kedip Saat Pindah Halaman)
   */
const savedTheme = localStorage.getItem("roms-theme");
if (savedTheme === "light") {
  document.body.classList.remove("dark-mode");
  document.body.classList.add("light-mode");
} else {
  document.body.classList.add("dark-mode");
  document.body.classList.remove("light-mode");
  // Pastikan html bersih dari class preload jika default-nya dark
  document.documentElement.classList.remove("light-theme-preload");
}

/*
   ROMS-DASH - Core Interaction Engines (Murni JavaScript Vanilla ES6)
   */
document.addEventListener("DOMContentLoaded", () => {
  //
  // KUMPULAN ELEMEN DOM
  //
  const mainHeader = document.getElementById("roms-main-header");
  const miniBar = document.querySelector(".roms-mini-topbar");
  const scrollProgBar = document.getElementById("roms-scroll-progress");
  const hamburgerTrigger = document.getElementById("sidebar-hamburger-trigger");
  const scrollTopTrigger = document.getElementById("scroll-to-top-trigger");
  const themeModeToggle = document.getElementById("theme-switcher-toggle");
  const mobileMainMenuBtn = document.getElementById("mobile-main-menu-btn");

  const sidebar = document.getElementById("roms-sidebar-panel");
  const workspace = document.getElementById("roms-workspace-area");
  const bodyContainer = document.body;

  //
  // 1. LOGIKA PENGGULIRAN (SCROLL CORE ENGINE)
  //
  window.addEventListener("scroll", () => {
    const currentScrollPos = window.scrollY;
    const maxScrollableHeight =
      document.documentElement.scrollHeight - window.innerHeight;

    if (maxScrollableHeight > 0) {
      const dynamicPercentage = (currentScrollPos / maxScrollableHeight) * 100;
      if (scrollProgBar) scrollProgBar.style.width = `${dynamicPercentage}%`;
    }

    if (currentScrollPos > 25) {
      if (mainHeader) {
        mainHeader.classList.remove("capsule-curved");
        mainHeader.classList.add("flat-state");
      }
      bodyContainer.classList.add("adjust-scrolled-layout");
      if (miniBar) {
        miniBar.style.marginTop = "-30px";
        miniBar.style.opacity = "0";
      }
    } else {
      if (mainHeader) {
        mainHeader.classList.remove("flat-state");
        mainHeader.classList.add("capsule-curved");
      }
      bodyContainer.classList.remove("adjust-scrolled-layout");
      if (miniBar) {
        miniBar.style.marginTop = "0px";
        miniBar.style.opacity = "1";
      }
    }
  });

  //
  // 2. LOGIKA SAKELAR HAMBURGER MENU (SIDEBAR CONTROLLER)
  //
  if (hamburgerTrigger) {
    hamburgerTrigger.addEventListener("click", () => {
      if (window.innerWidth > 992) {
        if (sidebar && workspace) {
          sidebar.classList.toggle("collapsed");
          workspace.classList.toggle("expanded");
        }
      } else {
        bodyContainer.classList.toggle("show-sidebar-mobile");
      }
    });
  }

  //
  // 3. TOMBOL FLOATING KEMBALI KE ATAS (SMOOTH SCROLL TO TOP)
  //
  if (scrollTopTrigger) {
    scrollTopTrigger.addEventListener("click", () => {
      window.scrollTo({
        top: 0,
        behavior: "smooth",
      });
    });
  }

  //
  // 4. PENGENDALI MODE GELAP / TERANG (DENGAN PERBAIKAN SINKRONISASI)
  //
  if (themeModeToggle) {
    const themeIcon = themeModeToggle.querySelector("i");

    // Sesuaikan ikon saat halaman pertama dimuat
    if (themeIcon) {
      if (bodyContainer.classList.contains("dark-mode")) {
        themeIcon.className = "fa-solid fa-moon";
      } else {
        themeIcon.className = "fa-solid fa-sun";
      }
    }

    // Aksi klik sakelar tema
    themeModeToggle.addEventListener("click", () => {
      if (bodyContainer.classList.contains("dark-mode")) {
        // Pindah ke Light Mode
        bodyContainer.classList.remove("dark-mode");
        bodyContainer.classList.add("light-mode");
        localStorage.setItem("roms-theme", "light");
        if (themeIcon) themeIcon.className = "fa-solid fa-sun";
      } else {
        // Pindah ke Dark Mode
        bodyContainer.classList.remove("light-mode");
        bodyContainer.classList.add("dark-mode");
        localStorage.setItem("roms-theme", "dark");

        // KUNCI PERBAIKAN: Hapus kelas preloader di HTML agar isi & sidebar ikut gelap
        document.documentElement.classList.remove("light-theme-preload");

        if (themeIcon) themeIcon.className = "fa-solid fa-moon";
      }
    });
  }

  //
  // 5. PENGENDALI BOTTOM MENU KHUSUS MOBILE
  //
  if (mobileMainMenuBtn) {
    mobileMainMenuBtn.addEventListener("click", () => {
      bodyContainer.classList.toggle("show-sidebar-mobile");
      const circle = mobileMainMenuBtn.querySelector(".center-circle");
      if (circle) {
        circle.style.transform = "scale(0.85)";
        setTimeout(() => {
          circle.style.transform = "scale(1)";
        }, 150);
      }
    });
  }

  //
  // 6. LOAD EXTERNAL HTML & INISIALISASI DROPDOWN SIDEBAR
  //
  fetch("template/header.html")
    .then((response) => response.text())
    .then((data) => {
      const headerPlaceholder = document.getElementById("header-placeholder");
      if (headerPlaceholder) headerPlaceholder.innerHTML = data;
    });

  fetch("template/sidebar.html")
    .then((response) => response.text())
    .then((data) => {
      const sidebarPlaceholder = document.getElementById("sidebar-placeholder");
      if (sidebarPlaceholder) {
        sidebarPlaceholder.innerHTML = data;

        const dropdownTriggers = document.querySelectorAll(".dropdown-trigger");
        dropdownTriggers.forEach((trigger) => {
          trigger.addEventListener("click", function (e) {
            e.preventDefault();
            const parentLi = this.parentElement;
            parentLi.classList.toggle("dropdown-open");
            const submenu = parentLi.querySelector(".submenu");
            if (parentLi.classList.contains("dropdown-open")) {
              submenu.style.display = "block";
            } else {
              submenu.style.display = "none";
            }
          });
        });
      }
    });

  //
  // 7. TANGGAL REALTIME
  //
  function setRealtimeDate() {
    const hari = [
      "Minggu",
      "Senin",
      "Selasa",
      "Rabu",
      "Kamis",
      "Jumat",
      "Sabtu",
    ];
    const bulan = [
      "Januari",
      "Februari",
      "Maret",
      "April",
      "Mei",
      "Juni",
      "Juli",
      "Agustus",
      "September",
      "Oktober",
      "November",
      "Desember",
    ];

    const waktuUser = new Date();
    const namaHari = hari[waktuUser.getDay()];
    const tanggal = waktuUser.getDate();
    const namaBulan = bulan[waktuUser.getMonth()];
    const tahun = waktuUser.getFullYear().toString().slice(-2);

    const formatTanggal = `${namaHari}, ${tanggal} ${namaBulan} ${tahun}`;
    const dateElement = document.getElementById("realtime-date");

    if (dateElement) {
      dateElement.textContent = formatTanggal;
    }
  }
  setRealtimeDate();
});
/*
   ADVANCED TABLE LOGIC (Sorting, Search, Checkbox, Modals)
   */
document.addEventListener("DOMContentLoaded", function () {
  const table = document.getElementById("advancedDataTable");

  // PENGAMAN: Jika di halaman ini tidak ada tabel 'advancedDataTable', hentikan script di sini
  // Ini mencegah error pada halaman lain
  if (!table) return;

  const headers = table.querySelectorAll("th.roms-sortable");
  const tbody = table.querySelector("tbody");

  // 1. LOGIKA PENGURUTAN KOLOM (SORTING)
  headers.forEach((header, index) => {
    let asc = true;
    header.addEventListener("click", () => {
      headers.forEach((h) => {
        h.classList.remove("active-sort");
        const icon = h.querySelector(".roms-sort-icon");
        if (icon) icon.className = "fa-solid fa-sort roms-sort-icon";
      });

      header.classList.add("active-sort");
      const currentIcon = header.querySelector(".roms-sort-icon");
      const rows = Array.from(tbody.querySelectorAll("tr"));

      rows.sort((rowA, rowB) => {
        const cellA = rowA.children[index + 1].innerText.trim();
        const cellB = rowB.children[index + 1].innerText.trim();
        const numA = parseFloat(cellA);
        const numB = parseFloat(cellB);

        if (!isNaN(numA) && !isNaN(numB)) {
          return asc ? numA - numB : numB - numA;
        }
        return asc ? cellA.localeCompare(cellB) : cellB.localeCompare(cellA);
      });

      currentIcon.className = asc
        ? "fa-solid fa-sort-up roms-sort-icon"
        : "fa-solid fa-sort-down roms-sort-icon";
      asc = !asc;
      rows.forEach((row) => tbody.appendChild(row));
    });
  });

  // 2. LOGIKA FITUR PENCARIAN (SEARCH BOX)
  const searchInput = document.getElementById("roms-table-search");
  if (searchInput) {
    searchInput.addEventListener("keyup", function () {
      const filter = searchInput.value.toLowerCase();
      tbody.querySelectorAll("tr").forEach((row) => {
        row.style.display = row.innerText.toLowerCase().includes(filter)
          ? ""
          : "none";
      });
    });
  }

  // 3. LOGIKA CENTANG SEMUA (SELECT ALL CHECKBOX)
  const selectAll = document.getElementById("selectAllCheckbox");
  if (selectAll) {
    selectAll.addEventListener("change", function () {
      tbody
        .querySelectorAll(".row-checkbox")
        .forEach((cb) => (cb.checked = this.checked));
    });
  }

  // 4. LOGIKA MENYUPLAI DATA KE MODAL SECARA DINAMIS
  tbody.addEventListener("click", function (e) {
    // Ketika tombol Edit diklik
    const editBtn = e.target.closest(".btn-edit-trigger");
    if (editBtn) {
      document.getElementById("edit-id").value = editBtn.dataset.id || "";
      document.getElementById("edit-name").value = editBtn.dataset.name || "";
      document.getElementById("edit-dept").value = editBtn.dataset.dept || "";
    }

    // Ketika tombol Delete diklik
    const deleteBtn = e.target.closest(".btn-delete-trigger");
    if (deleteBtn) {
      document.getElementById("delete-id-span").innerText =
        deleteBtn.dataset.id || "";
      document.getElementById("delete-name-span").innerText =
        deleteBtn.dataset.name || "";
      document.getElementById("confirm-delete-btn").href =
        "action/delete.php?id=" + deleteBtn.dataset.id;
    }
  });
});
/*
   CHARTJS DASHBOARD ENGINE
   */
document.addEventListener("DOMContentLoaded", function () {
  // Cek apakah library Chart.js terpasang
  if (typeof Chart === "undefined") return;

  // Pengaturan Default Warna Chart (Adaptif)
  const isDark = document.body.classList.contains("dark-mode");
  const gridColor = isDark
    ? "rgba(255, 255, 255, 0.05)"
    : "rgba(0, 0, 0, 0.05)";
  const textColor = isDark ? "#94a3b8" : "#64748b";

  Chart.defaults.color = textColor;
  Chart.defaults.borderColor = gridColor;

  // 1. BAR CHART
  const ctxBar = document.getElementById("romsBarChart");
  if (ctxBar) {
    new Chart(ctxBar, {
      type: "bar",
      data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep"],
        datasets: [
          {
            label: "Dataset 1",
            data: [80, 45, 70, 50, 40, 60, 90, 70, 80],
            backgroundColor: "#4a85f6",
            borderRadius: 4,
          },
          {
            label: "Dataset 2",
            data: [30, 20, 35, 25, 20, 30, 45, 35, 40],
            backgroundColor: "#93c5fd",
            borderRadius: 4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
      },
    });
  }

  // 2. LINE CHART
  const ctxLine = document.getElementById("romsLineChart");
  if (ctxLine) {
    new Chart(ctxLine, {
      type: "line",
      data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep"],
        datasets: [
          {
            label: "S1",
            data: [80, 50, 75, 40, 50, 45, 30, 50, 70],
            borderColor: "#fff",
            tension: 0.4,
          },
          {
            label: "S2",
            data: [40, 30, 40, 35, 50, 60, 55, 40, 50],
            borderColor: "#4a85f6",
            tension: 0.4,
          },
          {
            label: "S3",
            data: [20, 15, 20, 10, 15, 10, 15, 20, 25],
            borderColor: "#34d399",
            tension: 0.4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
      },
    });
  }

  // 3. PIE CHART
  const ctxPie = document.getElementById("romsPieChart");
  if (ctxPie) {
    new Chart(ctxPie, {
      type: "pie",
      data: {
        labels: ["Clothing", "Shoes", "Electronics", "Books", "Cosmetics"],
        datasets: [
          {
            data: [35, 15, 20, 20, 10],
            backgroundColor: [
              "#4a85f6",
              "#8b5cf6",
              "#34d399",
              "#60a5fa",
              "#334155",
            ],
            borderWidth: 0,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: "right" } },
      },
    });
  }

  // 4. AREA CHART
  const ctxArea = document.getElementById("romsAreaChart");
  if (ctxArea) {
    new Chart(ctxArea, {
      type: "line",
      data: {
        labels: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov"],
        datasets: [
          {
            label: "Traffic",
            data: [30, 60, 40, 50, 45, 80, 45, 60],
            fill: true,
            backgroundColor: "rgba(74, 133, 246, 0.2)",
            borderColor: "#4a85f6",
            tension: 0.4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
      },
    });
  }
});
