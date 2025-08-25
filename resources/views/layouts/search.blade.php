<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pencarian</title>
  <style>
    /* Search */
    .search-container {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 20px;
    }

    .search-box {
        position: relative;
        width: 250px;
    }

    .search-input {
        width: 80%;
        padding: 10px 35px 10px 12px;
        border: 1px solid #ccc;
        border-radius: 10px;
        font-size: 14px;
        outline: none;
        background-color: #fff;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0,123,255,0.3);
    }

    .search-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        color: #007bff;
    }

    /* No Results */
    .no-results {
        display: none;
        text-align: center;
        padding: 40px 20px;
        background-color: #f9f9f9;
        border: 1px dashed #ccc;
        border-radius: 12px;
        margin-top: 20px;
        animation: fadeIn 0.3s ease;
    }

    .no-results-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        color: #555;
    }

    .no-results-content svg {
        stroke: #007bff;
    }

    .no-results-content p {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
    }

    .no-results-content small {
        font-size: 14px;
        color: #888;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        /* Search */
        .search-container {
            justify-content: flex-end; 
            margin-bottom: 15px;
        }

        .search-box {
            width: 200px;
        }

        .search-input {
            width: 80%;
            padding: 8px 30px 8px 10px;
            font-size: 13px;
        }

        .search-icon {
            right: 10px;
            font-size: 14px;
        }

        /* No Results */
        .no-results {
            padding: 25px 15px;
            margin-top: 15px;
        }

        .no-results-content p {
            font-size: 16px;
        }

        .no-results-content small {
            font-size: 12px;
        }
    }
  </style>
</head>
<body>

  <!-- Search Box -->
  <div class="search-container">
    <div class="search-box">
      <input 
        type="text" 
        class="search-input" 
        placeholder="Cari..." 
        id="searchInput"
      >
      <span class="search-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
             viewBox="0 0 24 24" stroke="currentColor" width="16" height="16">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
        </svg>
      </span>
    </div>
  </div>

  <!-- Pesan Tidak Ada Hasil -->
  <div class="no-results" id="noResults">
    <div class="no-results-content">
      <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" 
           viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
      </svg>
      <p>Tidak ada hasil yang ditemukan.</p>
      <small>Coba periksa ejaan atau gunakan kata kunci lain.</small>
    </div>
  </div>
</body>
</html>
