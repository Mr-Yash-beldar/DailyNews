<?php
// index.php : Dashboard & UI
require_once "db.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Daily News Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: #f7f7f7;
        }

        .page-header {
            margin-top: 20px;
        }

        /* Loading overlay */
        #loadingOverlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            z-index: 9999;
            display: none;
        }

        #loadingOverlay .spinner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .spinner .bounce {
            width: 18px;
            height: 18px;
            background-color: #337ab7;
            border-radius: 100%;
            display: inline-block;
            -webkit-animation: bouncedelay 1.4s infinite ease-in-out both;
            animation: bouncedelay 1.4s infinite ease-in-out both;
            margin: 0 3px;
        }

        .spinner .bounce1 {
            -webkit-animation-delay: -0.32s;
            animation-delay: -0.32s;
        }

        .spinner .bounce2 {
            -webkit-animation-delay: -0.16s;
            animation-delay: -0.16s;
        }

        @-webkit-keyframes bouncedelay {

            0%,
            80%,
            100% {
                -webkit-transform: scale(0)
            }

            40% {
                -webkit-transform: scale(1.0)
            }
        }

        @keyframes bouncedelay {

            0%,
            80%,
            100% {
                transform: scale(0);
            }

            40% {
                transform: scale(1.0);
            }
        }

        /* Card/thumbnail overrides */
        .news-card {
            margin-bottom: 20px;
        }

        .news-thumb {
            width: 100%;
            height: 180px;
            background-size: cover;
            background-position: center;
            background-color: #ddd;
        }

        .news-meta {
            color: #777;
            font-size: 12px;
            margin-top: 8px;
        }

        .news-actions {
            margin-top: 10px;
        }

        .filters .form-group {
            margin-right: 10px;
        }
    </style>
    <script>
        // Helpers to show/hide loading overlay globally
        function showLoading() { $("#loadingOverlay").show(); }
        function hideLoading() { $("#loadingOverlay").hide(); }
    </script>
</head>

<body>
    <div id="loadingOverlay">
        <div class="spinner">
            <div class="bounce bounce1"></div>
            <div class="bounce bounce2"></div>
            <div class="bounce"></div>
            <div style="margin-top:8px;color:#337ab7;">Loading...</div>
        </div>
    </div>

    <div class="container">
        <div class="page-header text-center">
            <h2>Daily News Management</h2>
        </div>

        <!-- Search & Filter -->
        <div class="row filters align-items-end" style="margin-bottom:15px;">
            <div class="col-sm-4 mb-2">
                <input type="text" id="search" class="form-control" placeholder="Search News Title...">
            </div>
            <div class="col-sm-3 mb-2">
                <select id="filterCategory" class="form-select">
                    <option value="">All Categories</option>
                    <option value="Politics">Politics</option>
                    <option value="Sports">Sports</option>
                    <option value="Technology">Technology</option>
                    <option value="Entertainment">Entertainment</option>
                </select>
            </div>
            <div class="col-sm-3 mb-2">
                <select id="filterStatus" class="form-select">
                    <option value="">All Status</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <div class="col-sm-2 text-end mb-2">
                <button id="btnAdd" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newsModal">+ Add
                    News</button>
            </div>
        </div>

        <!-- News Grid -->
        <div id="newsGrid" class="row">
            <!-- Cards will be injected here by JS -->
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center" id="pagination"></ul>
        </nav>
    </div>

    <!-- Modal Form (Add/Edit) -->
    <div class="modal fade" id="newsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form id="newsForm" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="newsModalLabel">Add News</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="News_Id" id="News_Id">
                        <div class="mb-3">
                            <label class="form-label">Title *</label>
                            <input type="text" name="News_Title" id="News_Title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description *</label>
                            <textarea name="News_Description" id="News_Description" class="form-control" rows="8"
                                required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Banner Image</label>
                            <input type="file" name="News_Banner_Image" id="News_Banner_Image" class="form-control">
                            <div class="form-text">Max 5MB, JPG/PNG only</div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">Category *</label>
                                    <select name="Category" id="Category" class="form-select" required>
                                        <option value="">Select Category</option>
                                        <option value="Politics">Politics</option>
                                        <option value="Sports">Sports</option>
                                        <option value="Technology">Technology</option>
                                        <option value="Entertainment">Entertainment</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">Date *</label>
                                    <input type="date" name="News_Date" id="News_Date" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">Region</label>
                                    <input type="text" name="Region" id="Region" class="form-control">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="Status" id="Status" class="form-select">
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">Language</label>
                                    <input type="text" name="Language" id="Language" class="form-control">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">City</label>
                                    <input type="text" name="City" id="City" class="form-control">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-3">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="Country" id="Country" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Save</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>

</html>