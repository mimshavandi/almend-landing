// Contact form: records when the page was opened, so the server can ignore a form that was sent
// within 3 seconds (a bot sign). It sends nothing itself and stores nothing. The form works
// without it.
(function () {
  var form = document.querySelector("form[data-contact]");
  var t = form && form.querySelector('input[name="t"]');
  if (t) t.value = String(Date.now());
})();
