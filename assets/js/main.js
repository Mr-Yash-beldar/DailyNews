$(document).ready(function () {
  function showLoading() {
    if (window.showLoading) window.showLoading();
  }
  function hideLoading() {
    if (window.hideLoading) window.hideLoading();
  }

  loadNews();

  //cards
  function loadNews(page = 1) {
    let search = $("#search").val();
    let category = $("#filterCategory").val();
    let status = $("#filterStatus").val();

    showLoading();
    $.ajax({
      url: "news_action.php",
      type: "POST",
      data: { action: "list", page, search, category, status },
      dataType: "json",
      complete: hideLoading,
      success: function (res) {
        if (res.status === "success") {
          renderGrid(res.data);
          renderPagination(res.totalRecords, res.limit, page);
        }
      },
      error: function () {
        hideLoading();
        alert("Failed to fetch news.");
      },
    });
  }

  function escapeHtml(s) {
    return String(s || "").replace(/[&<>"']/g, function (c) {
      return {
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;",
      }[c];
    });
  }

  function shortText(txt, max = 120) {
    const t = (txt || "").trim();
    return t.length > max ? t.substring(0, max - 1) + "…" : t;
  }

  function renderGrid(items) {
    const $grid = $("#newsGrid");
    $grid.empty();
    if (!items || items.length === 0) {
      $grid.html(
        '<div class="col-12"><div class="alert alert-info">No records found.</div></div>'
      );
      return;
    }
    $.each(items, function (i, item) {
      const img = item.News_Banner_Image
        ? "uploads/" + item.News_Banner_Image
        : "";
      const bgStyle = img
        ? `style="background-image:url('${img.replace(/'/g, "%27")}')"`
        : "";
      const created = item.CreatedOn
        ? new Date(item.CreatedOn).toLocaleString()
        : "";
      const updated = item.UpdatedOn
        ? new Date(item.UpdatedOn).toLocaleString()
        : "";
      const dateLine =
        created || updated
          ? `<div class="news-meta">${created ? "Created: " + created : ""}${
              updated ? " · Updated: " + updated : ""
            }</div>`
          : "";

      // 3 cards per line on md+ screens
      const card = `
        <div class="col-12 col-sm-6 col-md-4 mb-3">
          <div class="card h-100 news-card" data-id="${item.News_Id}">
            <div class="news-thumb" ${bgStyle}></div>
            <div class="card-body">
              <h5 class="card-title" style="margin-top:0;">${escapeHtml(
                item.News_Title
              )}</h5>
              <div><span class="badge text-bg-primary">${escapeHtml(
                item.Category || ""
              )}</span> <span class="text-muted">${escapeHtml(
        item.News_Date || ""
      )}</span></div>
              <p class="card-text" style="margin-top:8px;">${escapeHtml(
                shortText(item.News_Description, 160)
              )}</p>
              ${dateLine}
              <div class="news-actions mt-2">
                <button class="btn btn-sm btn-info editBtn" data-id="${
                  item.News_Id
                }">Edit</button>
                <button class="btn btn-sm btn-danger deleteBtn" data-id="${
                  item.News_Id
                }">Delete</button>
                <button class="btn btn-sm btn-outline-secondary viewBtn" data-id="${
                  item.News_Id
                }">View</button>
              </div>
            </div>
          </div>
        </div>`;
      $grid.append(card);
    });
  }

  function renderPagination(totalRecords, limit, currentPage) {
    const totalPages = Math.max(1, Math.ceil(totalRecords / limit));
    let html = "";
    const prevDisabled = currentPage <= 1 ? " disabled" : "";
    const nextDisabled = currentPage >= totalPages ? " disabled" : "";
    // Previous
    html += `<li class="page-item${prevDisabled}"><a class="page-link pageBtnPrev" href="#" data-page="${Math.max(
      1,
      currentPage - 1
    )}" tabindex="-1">Previous</a></li>`;
    // Numbered pages
    for (let i = 1; i <= totalPages; i++) {
      html += `<li class="page-item ${
        i === currentPage ? "active" : ""
      }"><a href="#" class="page-link pageBtn" data-page="${i}">${i}</a></li>`;
    }
    // Next
    html += `<li class="page-item${nextDisabled}"><a class="page-link pageBtnNext" href="#" data-page="${Math.min(
      totalPages,
      currentPage + 1
    )}">Next</a></li>`;
    $("#pagination").html(html);
  }

  // ================= Pagination =================
  $(document).on("click", ".pageBtn", function (e) {
    e.preventDefault();
    let page = $(this).data("page");
    loadNews(page);
  });
  $(document).on("click", ".pageBtnPrev, .pageBtnNext", function (e) {
    e.preventDefault();
    let page = $(this).data("page");
    loadNews(page);
  });

  // ================= Search & Filters =================
  $("#search, #filterCategory, #filterStatus").on("keyup change", function () {
    loadNews();
  });

  // ================= Open Add Form =================
  $("#btnAdd").click(function () {
    $("#newsForm")[0].reset();
    $("#News_Id").val("");
    $("#newsModalLabel").text("Add News");
  });

  // ================= Save (Add/Edit) =================
  $("#newsForm").submit(function (e) {
    e.preventDefault();
    let formData = new FormData(this);
    let id = $("#News_Id").val();
    formData.append("action", id ? "edit" : "add");
    showLoading();
    $.ajax({
      url: "news_action.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      dataType: "json",
      complete: function () {
        hideLoading();
      },
      success: function (res) {
        alert(res.message);
        if (res.status === "success") {
          // Bootstrap 5 modal hide
          var modalEl = document.getElementById("newsModal");
          var modal =
            bootstrap.Modal.getInstance(modalEl) ||
            new bootstrap.Modal(modalEl);
          modal.hide();
          loadNews();
        }
      },
      error: function () {
        alert("Failed to save.");
      },
    });
  });

  // ================= Edit =================
  $(document).on("click", ".editBtn", function () {
    let id = $(this).data("id");
    showLoading();
    $.ajax({
      url: "news_action.php",
      type: "POST",
      data: { action: "get", id },
      dataType: "json",
      complete: function () {
        hideLoading();
      },
      success: function (res) {
        if (res.status === "success") {
          let d = res.data;
          $("#News_Id").val(d.News_Id);
          $("#News_Title").val(d.News_Title);
          $("#News_Description").val(d.News_Description);
          $("#Category").val(d.Category);
          $("#News_Date").val(d.News_Date);
          $("#Region").val(d.Region);
          $("#Status").val(d.Status);
          $("#Language").val(d.Language);
          $("#City").val(d.City);
          $("#Country").val(d.Country);
          $("#newsModalLabel").text("Edit News");
          var modalEl = document.getElementById("newsModal");
          var modal =
            bootstrap.Modal.getInstance(modalEl) ||
            new bootstrap.Modal(modalEl);
          modal.show();
        } else {
          alert(res.message);
        }
      },
      error: function () {
        alert("Failed to load record.");
      },
    });
  });

  // ================= View (full detail) =================
  $(document).on(
    "click",
    ".viewBtn, .news-card .news-thumb, .news-card h5",
    function () {
      // Navigate to detail page with id (optional enhancement could be a modal)
      let id = $(this).closest(".news-card").data("id") || $(this).data("id");
      if (id) window.location.href = "news.php?id=" + encodeURIComponent(id);
    }
  );

  // ================= Delete =================
  $(document).on("click", ".deleteBtn", function (e) {
    e.stopPropagation();
    if (!confirm("Are you sure you want to delete this record?")) return;
    let id = $(this).data("id");
    showLoading();
    $.ajax({
      url: "news_action.php",
      type: "POST",
      data: { action: "delete", id },
      dataType: "json",
      complete: function () {
        hideLoading();
      },
      success: function (res) {
        alert(res.message);
        if (res.status === "success") {
          loadNews();
        }
      },
      error: function () {
        alert("Failed to delete.");
      },
    });
  });
});
