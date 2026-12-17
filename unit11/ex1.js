const studentsList = document.getElementById("studentsList");
const errorMsg = document.getElementById("errorMsg");

async function loadStudents() {
  try {
    const response = await fetch("students.json");

    if (!response.ok) {
      throw new Error("تعذر قراءة ملف البيانات");
    }

    const students = await response.json();
    studentsList.innerHTML = "";

    for (let i = 0; i < students.length; i++) {
      const li = document.createElement("li");
      li.textContent = students[i].name + " - الدرجة: " + students[i].grade;
      studentsList.appendChild(li);
    }
  } catch (err) {
    errorMsg.textContent = "حدث خطأ أثناء جلب البيانات: " + err.message;
  }
}

loadStudents();