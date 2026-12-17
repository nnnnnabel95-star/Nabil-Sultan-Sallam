/*
  مقارنة كتابية:
  في Vue نحدث قيمة count داخل دالة data، فتتحدث الواجهة تلقائيًا دون استدعاء querySelector أو textContent يدويًا.
  أما في جافاسكريبت الخام (DOM) فنحتاج للوصول للعنصر وتحديث textContent يدويًا بعد كل ضغطة زر، ويزداد الجهد كلما كبرت الصفحة.
*/

const app = Vue.createApp({
  data: function () {
    return {
      count: 0
    };
  },
  methods: {
    increment: function () {
      this.count = this.count + 1;
    },
    decrement: function () {
      if (this.count > 0) {
        this.count = this.count - 1;
      }
    }
  }
});

app.mount("#app");