const fs = require('fs');

function prepare() {
	if (!fs.existsSync('build'))
		fs.mkdirSync('build');
}

function copy() {
	fs.copyFileSync('src/client/index.html', 'build/index.html');
	fs.copyFileSync('src/client/main.js', 'build/main.js');
	fs.copyFileSync('src/client/style.css', 'build/style.css');
}

prepare(); 
copy();    