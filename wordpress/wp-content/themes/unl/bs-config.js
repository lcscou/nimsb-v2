
module.exports = {
  proxy: "http://nimsb.local",
  files: [
    "./**/*.php",
    "./style.css",
    "./css/**/*.css",
    "./js/**/*.js"
  ],
  notify: false,
  open: true,
  ghostMode: {
    clicks: true,
    location: true,
    forms: true,
    scroll: true
  }
};
