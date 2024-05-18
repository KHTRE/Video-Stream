const fs = require('fs');

function prepare() {
	if (!fs.existsSync('build'))
		fs.mkdirSync('build');
}

function copy() {
	fs.copyFileSync('scr/client/index.html', 'build/index.html');
	fs.copyFileSync('scr/client/main.js', 'build/main.js');
	fs.copyFileSync('scr/client/style.css', 'build/style.css');
}

prepare(); 
copy();    