const d = new Date();
const day = d.getDate();
const month = 1+d.getMonth();
const year = d.getFullYear();

const hour = d.getHours();
const minutes = d.getMinutes();
const seconds = d.getSeconds();
const date = day+'-'+month+'-'+year+' '+hour+':'+minutes+':'+seconds;
document.write(date);