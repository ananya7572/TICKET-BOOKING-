// Turn red star green when required fields are valid
document.addEventListener('input', function(e){
  const el = e.target;
  if(!el.matches('input[required], select[required]')) return;
  const label = el.closest('.form-group')?.querySelector('label .req');
  if(!label) return;
  const valid = el.value.trim().length > 0;
  if(valid) label.classList.add('star-valid');
  else label.classList.remove('star-valid');
});

// simple confirm cancel booking
function confirmCancel() {
  return confirm('Are you sure you want to cancel this booking?');
}
