document.getElementById('enrollForm')?.addEventListener('submit', function(e) {
  const age = parseInt(this.age.value);
  if (age < 18) {
    alert('You must be at least 18 years old to enroll.');
    e.preventDefault();
  }
});
