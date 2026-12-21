// 1. Dinamik özellik: Açık/koyu tema değiştirme
const themeToggle = document.getElementById("themeToggle");

themeToggle.addEventListener("click", () => {
  document.body.classList.toggle("dark-mode");
  const darkModeIsActive = document.body.classList.contains("dark-mode");
  themeToggle.textContent = darkModeIsActive ? "☀" : "☾";
  themeToggle.setAttribute(
    "aria-label",
    darkModeIsActive ? "Açık temaya geç" : "Koyu temaya geç"
  );
});

// 2. Dinamik özellik: Projeleri kategoriye göre filtreleme
const filterButtons = document.querySelectorAll(".filter-btn");
const projectItems = document.querySelectorAll(".project-item");

filterButtons.forEach((button) => {
  button.addEventListener("click", () => {
    const selectedCategory = button.dataset.filter;

    filterButtons.forEach((item) => item.classList.remove("active"));
    button.classList.add("active");

    projectItems.forEach((project) => {
      const category = project.dataset.category;
      const shouldShow =
        selectedCategory === "all" || category === selectedCategory;

      project.classList.toggle("d-none", !shouldShow);
    });
  });
});

// 3. İstemci tarafı form kontrolü: boş alan ve e-posta doğrulama
const contactForm = document.getElementById("contactForm");

contactForm.addEventListener("submit", (event) => {
  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const message = document.getElementById("message").value.trim();

  const nameError = document.getElementById("nameError");
  const emailError = document.getElementById("emailError");
  const messageError = document.getElementById("messageError");
  const formNote = document.getElementById("formNote");

  nameError.textContent = "";
  emailError.textContent = "";
  messageError.textContent = "";
  formNote.textContent = "";

  let isValid = true;
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (name === "") {
    nameError.textContent = "Ad soyad alanı boş bırakılamaz.";
    isValid = false;
  }

  if (email === "") {
    emailError.textContent = "E-posta alanı boş bırakılamaz.";
    isValid = false;
  } else if (!emailPattern.test(email)) {
    emailError.textContent = "Geçerli bir e-posta adresi yazın.";
    isValid = false;
  }

  if (message === "") {
    messageError.textContent = "Mesaj alanı boş bırakılamaz.";
    isValid = false;
  }

  if (!isValid) {
    event.preventDefault();
    formNote.textContent = "Lütfen hatalı alanları kontrol edin.";
  }
});
