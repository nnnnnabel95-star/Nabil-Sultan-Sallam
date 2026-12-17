const num1 = Number(prompt("أدخل الرقم الأول:"));
const num2 = Number(prompt("أدخل الرقم الثاني:"));
const operator = prompt("أدخل العملية المطلوبة (+, -, *, /):");

if (Number.isNaN(num1) || Number.isNaN(num2)) {
  alert("خطأ: يرجى إدخال أرقام صحيحة.");
} else {
  let result;
  switch (operator) {
    case "+":
      result = num1 + num2;
      alert("الناتج: " + result);
      break;
    case "-":
      result = num1 - num2;
      alert("الناتج: " + result);
      break;
    case "*":
      result = num1 * num2;
      alert("الناتج: " + result);
      break;
    case "/":
      if (num2 === 0) {
        alert("خطأ: لا يمكن القسمة على صفر.");
      } else {
        result = num1 / num2;
        alert("الناتج: " + result);
      }
      break;
    default:
      alert("عملية غير صحيحة! استخدم (+, -, *, /) فقط.");
  }
}