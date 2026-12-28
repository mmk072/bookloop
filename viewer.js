function loadPdf(src, limit) {
    viewer = document.getElementById('pdfviewer')
    if (typeof pdfjsLib == 'undefined') {
        viewer.innerHTML = "<p class='pdfloading'>PDF viewer is not available.</p>"
        return
    }
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js'
    viewer.innerHTML = "<p class='pdfloading'>Loading PDF...</p>"
    task = pdfjsLib.getDocument(src)
    task.promise.then(function(pdf) {
        viewer.innerHTML = ''
        total = pdf.numPages
        max = (limit > 0 && limit < total) ? limit : total
        renderPages(pdf, 1, max, viewer)
    })
}

function renderPages(pdf, start, max, viewer) {
    if (start > max) return
    pdf.getPage(start).then(function(page) {
        viewport = page.getViewport({ scale: 1.3 })
        canvas = document.createElement('canvas')
        canvas.className = 'pdfpage'
        canvas.width = viewport.width
        canvas.height = viewport.height
        ctx = canvas.getContext('2d')
        page.render({ canvasContext: ctx, viewport: viewport }).promise.then(function() {
            viewer.appendChild(canvas)
            renderPages(pdf, start + 1, max, viewer)
        })
    })
}

function initPdfViewer() {
    viewer = document.getElementById('pdfviewer')
    if (viewer == null) return
    src = viewer.getAttribute('data-src')
    limit = parseInt(viewer.getAttribute('data-limit'), 10)
    if (limit == null || isNaN(limit)) limit = 0
    loadPdf(src, limit)
}

initPdfViewer()
