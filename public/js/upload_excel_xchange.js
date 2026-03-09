const form = document.querySelector("form"),
  fileInput = document.querySelector(".file-input"),
  progressArea = document.querySelector(".progress-area"),
  uploadedArea = document.querySelector(".uploaded-area");
  errorArea = document.querySelector(".error-area");

form.addEventListener("click", () => {
  fileInput.click();
});

fileInput.onchange = ({ target }) => {
  let file = target.files[0];
  if (file) {
    var type_allow = /(\.xls|\.xlsx|\.csv)$/i;
    let fileName = file.name;
    if (!type_allow.exec(fileName)) {
      errorArea.innerHTML = `<p style="color: red;">The file is not in the correct format. Please upload the Excel file.</p>`;
      fileInput.value = "";
      return;
    }
    if (fileName.length >= 12) {
      let splitName = fileName.split(".");
      fileName = splitName[0].substring(0, 13) + "... ." + splitName[1];
    }
    uploadFile(file);
  }
};

function uploadFile(file) {
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "?mod=admin&action=handleUploadXchange");
  xhr.upload.addEventListener("progress", ({ loaded, total }) => {
    let fileLoaded = Math.floor((loaded / total) * 100);
    let fileTotal = Math.floor(total / 1000);
    fileTotal < 1024
      ? (fileSize = fileTotal + " KB")
      : (fileSize = (loaded / (1024 * 1024)).toFixed(2) + " MB");
    let progressHTML = `<li class="row">
                          <i class="fas fa-file-alt"></i>
                          <div class="content">
                            <div class="details">
                              <span class="name">${file.name} • Uploading</span>
                              <span class="percent">${fileLoaded}%</span>
                            </div>
                            <div class="progress-bar">
                              <div class="progress" style="width: ${fileLoaded}%"></div>
                            </div>
                          </div>
                        </li>`;
    uploadedArea.classList.add("onprogress");
    progressArea.innerHTML = progressHTML;
    if (loaded == total) {
      progressArea.innerHTML = "";
      let uploadedHTML = `<li class="row">
                            <div class="content upload">
                              <i class="fas fa-file-alt"></i>
                              <div class="details">
                                <span class="name">${file.name} • Uploaded</span>
                                <span class="size">${fileSize}</span>
                              </div>
                            </div>
                            <i class="fas fa-check"></i>
                          </li>`;
      uploadedArea.classList.remove("onprogress");
      uploadedArea.insertAdjacentHTML("afterbegin", uploadedHTML);
    }
  });

  xhr.onload = function () {
    if (xhr.status == 200) {
      let response = JSON.parse(xhr.responseText);
      if (response.error) {
        errorArea.innerHTML = `<p style="color: red;">${response.error}</p>`;
      } else {
        let successCount = response.successCount;
        let skippedCount = response.skipped.length;
        let whitespaceErrorsCount = response.whitespaceErrors.length;
        let message = `<p style="color: green;">Number of records successfully uploaded: ${successCount}</p>`;
        if (skippedCount > 0) {
          message += `<p style="color: orange;">Number of failed records: ${skippedCount}</p>`;
          message += `<p style="color: orange;">The following rows have been omitted due to duplicate dates: ${response.skipped.join(
            ", "
          )}</p>`;
        }
        if (whitespaceErrorsCount > 0) {
          message += `<p style="color: red;">Number of records with whitespace errors: ${whitespaceErrorsCount}</p>`;
          message += `<p style="color: red;">The following rows have been omitted due to whitespace errors: ${response.whitespaceErrors.join(
            ", "
          )}</p>`;
        }
        errorArea.innerHTML = message;
      }
    } else {
      errorArea.innerHTML = `<p style="color: red;">File upload error: ${xhr.status}</p>`;
    }
  };

  let data = new FormData(form);
  data.append("file", file);
  xhr.send(data);
}
