$(document).ready(function () {
  function showLoading() {
    if (window.showLoading) window.showLoading();
  }
  function hideLoading() {
    if (window.hideLoading) window.hideLoading();
  }

  loadNews();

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

  function showAlert(message, type = "success") {
    const $box = $("#alertBox");
    $box.html(
      `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
      ${escapeHtml(message)}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>`
    );
    setTimeout(() => {
      $box.children(".alert").alert("close");
    }, 3000);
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

  function timeAgo(dateStr) {
    if (!dateStr) return "";
    const now = new Date();
    const date = new Date(dateStr);
    const diff = Math.floor((now - date) / 1000);
    if (diff < 60) return "just now";
    if (diff < 3600) return Math.floor(diff / 60) + " min ago";
    if (diff < 86400) return Math.floor(diff / 3600) + " hr ago";
    if (diff < 604800) return Math.floor(diff / 86400) + " days ago";
    return date.toLocaleDateString();
  }

  function updateTimeAgo() {
    $(".time-ago").each(function () {
      const dateStr = $(this).data("date");
      $(this).text(timeAgo(dateStr));
    });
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
      const created = item.CreatedOn ? item.CreatedOn : "";
      const updated = item.UpdatedOn ? item.UpdatedOn : "";
      const dateLine =
        created || updated
          ? `<div class="news-meta">
            ${
              created
                ? 'Created: <span class="time-ago" data-date="' +
                  created +
                  '"></span>'
                : ""
            }
            ${
              updated
                ? ' · Updated: <span class="time-ago" data-date="' +
                  updated +
                  '"></span>'
                : ""
            }
          </div>`
          : "";

      const card = `
      <div class="col-12 col-sm-6 col-md-4 mb-3">
        <div class="card h-100 news-card" data-id="${item.News_Id}">
          <div class="news-thumb" ${bgStyle}></div>
          <div class="card-body">
            <h5 class="card-title" style="margin-top:0;">${escapeHtml(
              item.News_Title
            )}</h5>
            <div>
              <span class="badge text-bg-primary">${escapeHtml(
                item.Category || ""
              )}</span>
              <span class="text-muted">${escapeHtml(
                item.News_Date || ""
              )}</span>
            </div>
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
    updateTimeAgo();
    if (!window._timeAgoInterval) {
      window._timeAgoInterval = setInterval(updateTimeAgo, 60000);
    }
  }

  function renderPagination(totalRecords, limit, currentPage) {
    const totalPages = Math.max(1, Math.ceil(totalRecords / limit));
    let html = "";
    const prevDisabled = currentPage <= 1 ? " disabled" : "";
    const nextDisabled = currentPage >= totalPages ? " disabled" : "";

    html += `<li class="page-item${prevDisabled}"><a class="page-link pageBtnPrev" href="#" data-page="${Math.max(
      1,
      currentPage - 1
    )}" tabindex="-1">Previous</a></li>`;

    for (let i = 1; i <= totalPages; i++) {
      html += `<li class="page-item ${
        i === currentPage ? "active" : ""
      }"><a href="#" class="page-link pageBtn" data-page="${i}">${i}</a></li>`;
    }

    html += `<li class="page-item${nextDisabled}"><a class="page-link pageBtnNext" href="#" data-page="${Math.min(
      totalPages,
      currentPage + 1
    )}">Next</a></li>`;
    $("#pagination").html(html);
  }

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

  $("#search, #filterCategory, #filterStatus").on("keyup change", function () {
    loadNews();
  });

  $("#btnAdd").click(function () {
    $("#newsForm")[0].reset();
    $("#News_Id").val("");
    $("#newsModalLabel").text("Add News");
  });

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
        showAlert(res.message, res.status === "success" ? "success" : "danger");
        if (res.status === "success") {
          var modalEl = document.getElementById("newsModal");
          var modal =
            bootstrap.Modal.getInstance(modalEl) ||
            new bootstrap.Modal(modalEl);
          modal.hide();
          loadNews();
        }
      },
      error: function () {
        showAlert("Failed to save.", "danger");
      },
    });
  });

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
          showAlert(
            res.message,
            res.status === "success" ? "success" : "danger"
          );
        }
      },
      error: function () {
        showAlert("Failed to load record.", "danger");
      },
    });
  });

  $(document).on(
    "click",
    ".viewBtn, .news-card .news-thumb, .news-card h5",
    function () {
      let id = $(this).closest(".news-card").data("id") || $(this).data("id");
      if (id) window.location.href = "news.php?id=" + encodeURIComponent(id);
    }
  );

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
        showAlert(res.message, res.status === "success" ? "success" : "danger");
        if (res.status === "success") {
          loadNews();
        }
      },
      error: function () {
        showAlert("Failed to delete.", "danger");
      },
    });
  });
});
