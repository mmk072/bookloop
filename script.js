function validateSignup(form) {
    fail = validateForename(form.fn.value)
    fail += validateSurname(form.sn.value)
    fail += validateUsername(form.un.value)
    fail += validatePassword(form.pw.value)
    fail += validateAge(form.age.value)
    fail += validateEmail(form.em.value)
    if (fail == "") return true
    else { alert(fail); return false }
}

function validateSignin(form) {
    fail = validateUsername(form.un.value)
    fail += validatePassword(form.pw.value)
    if (fail == "") return true
    else { alert(fail); return false }
}

function validateBook(form) {
    fail = validateTitle(form.title.value)
    fail += validateAuthor(form.author.value)
    fail += validatePrice(form.price.value, form.btype.value)
    fail += validateDescription(form.desc.value)
    fail += validateCover(form.cover.files[0])
    if (form.bookformat.value == "Digital") {
        fail += validatePdf(form.bookfile.files[0])
        fail += validatePreviewPages(form.previewpages.value)
    }
    if (fail == "") return true
    else { alert(fail); return false }
}

function validateRequest(form) {
    fail = validateMessage(form.msg.value)
    if (fail == "") return true
    else { alert(fail); return false }
}

function validateForename(field) {
    return (field == "") ? "No forename was entered\n" : ""
}

function validateSurname(field) {
    return (field == "") ? "No surname was entered\n" : ""
}

function validateUsername(field) {
    if (field == "") return "No username was entered\n"
    else if (field.length < 5) return "Username must be at least 5 characters\n"
    else if (/[^a-zA-Z0-9_-]/.test(field)) return "Username should only contain a-z, A-Z, 0-9, _ and -\n"
    return ""
}

function validatePassword(field) {
    if (field == "") return "No password was entered\n"
    else if (field.length < 6) return "Password must be at least 6 characters long\n"
    else if (!/[a-z]/.test(field) || !/[A-Z]/.test(field) || !/[0-9]/.test(field)) return "Password must contain one of a-z, A-Z, 0-9\n"
    return ""
}

function validateAge(field) {
    if (field == "") return "Age must not be empty\n"
    else if (isNaN(field)) return "Age must be a number\n"
    else if (field < 18 || field > 110) return "Age must be between 18 and 110\n"
    return ""
}

function validateEmail(field) {
    if (field == "") return "No email was entered\n"
    else if ((!((field.indexOf(".") > 0) && (field.indexOf("@") > 0))) || !/^[a-zA-Z0-9.@_-]+$/.test(field)) return "Email address is invalid\n"
    return ""
}

function validateTitle(field) {
    if (field == "") return "No book title was entered\n"
    else if (field.length < 3) return "Book title must be at least 3 characters\n"
    return ""
}

function validateAuthor(field) {
    if (field == "") return "No author name was entered\n"
    else if (!/[a-zA-Z]/.test(field)) return "Author name must contain letters\n"
    return ""
}

function validatePrice(field, btype) {
    if (btype == "Sell") {
        if (field == "") return "Price must not be empty for selling\n"
        else if (isNaN(field)) return "Price must be a number\n"
        else if (field <= 0) return "Price must be greater than 0\n"
    }
    return ""
}

function validateDescription(field) {
    if (field == "") return "No description was entered\n"
    else if (field.length < 10) return "Description must be at least 10 characters\n"
    return ""
}

function validateCover(file) {
    if (file == null || file == "") return "Please select a cover image\n"
    else if (!/\.(jpg|jpeg|png|gif)$/.test(file.name)) return "Cover must be a jpg, png or gif image\n"
    return ""
}

function validatePdf(file) {
    if (file == null || file == "") return "Please select a PDF file for the digital book\n"
    else if (!/\.pdf$/.test(file.name)) return "Book file must be a PDF\n"
    return ""
}

function validatePreviewPages(field) {
    if (field == "") return "Preview pages must not be empty\n"
    else if (isNaN(field)) return "Preview pages must be a number\n"
    else if (field < 1 || field > 20) return "Preview pages must be between 1 and 20\n"
    return ""
}

function validateMessage(field) {
    if (field == "") return "No message was entered\n"
    else if (field.length < 5) return "Message must be at least 5 characters\n"
    return ""
}

function liveSearch() {
    text = document.getElementById('search').value.toLowerCase()
    cards = document.getElementsByClassName('book-card')
    for (i = 0; i < cards.length; i++) {
        title = cards[i].getElementsByClassName('book-title')[0].innerHTML.toLowerCase()
        author = cards[i].getElementsByClassName('book-author')[0].innerHTML.toLowerCase()
        if (title.indexOf(text) > -1 || author.indexOf(text) > -1) cards[i].style.display = ''
        else cards[i].style.display = 'none'
    }
}

function confirmDelete() {
    return confirm("Are you sure you want to delete this book?")
}

function togglePrice() {
    btype = document.getElementById('btype').value
    price = document.getElementById('price')
    if (btype == 'Sell') price.disabled = false
    else { price.disabled = true; price.value = '' }
}

function toggleFormat() {
    fmt = document.getElementById('bookformat').value
    digital = document.getElementsByClassName('digital-only')
    for (i = 0; i < digital.length; i++) {
        if (fmt == 'Digital') digital[i].style.display = 'table-row'
        else digital[i].style.display = 'none'
    }
}

function previewCover() {
    file = document.getElementById('cover').files[0]
    img = document.getElementById('coverpreview')
    if (file != null) {
        img.src = URL.createObjectURL(file)
        img.style.display = 'block'
    }
}

function checkPriceType() {
    price = document.getElementById('price').value
    if (price != "" && typeof price == 'string') document.getElementById('pricemsg').innerHTML = 'Price type is ' + typeof price
}
