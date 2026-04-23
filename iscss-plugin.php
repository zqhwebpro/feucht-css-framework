"use strict";

const gulp = require("gulp");
const sass = require("gulp-sass");
const autoprefixer = require("gulp-autoprefixer");

sass.compiler = require("node-sass");

function css() {
  return gulp
    .src("./sass/**/*.scss")
    .pipe(
      sass({
        outputStyle: "exanded",
        indentType: "tab",
        indentWidth: "1"
      }).on("error", sass.logError)
    )
    .pipe(gulp.dest("./css"))
    .pipe(autoprefixer({ cascade: false }));
}

function watchCss() {
  return gulp.watch("./sass/**/*.scss", css);
}

exports.css = css;
exports.watch = gulp.series(css, gulp.parallel(watchCss));