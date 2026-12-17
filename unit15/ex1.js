const serviceLinks = document.querySelectorAll(".service-link");
const selectedService = document.getElementById("selectedService");

for (let i = 0; i < serviceLinks.length; i++) {
  serviceLinks[i].addEventListener("click", function (event) {
    event.preventDefault();
    const serviceName = this.textContent.trim();
    selectedService.textContent = "تم اختيار الخدمة: " + serviceName;
  });
}