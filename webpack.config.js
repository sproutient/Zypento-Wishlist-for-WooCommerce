const path = require('path');
const MiniCssExtractPlugin = require("mini-css-extract-plugin");

module.exports = [

	{
		output: {
			  path: path.resolve(__dirname, 'assets/css/'),
			  filename: 'admin1.css',
		},
		name: 'admin-css',
		entry: ['./assets/css/src/admin.scss'],
		mode: 'production',
		plugins: [new MiniCssExtractPlugin({ filename: 'admin.css' })],
		module: {
			rules: [
			  {
				test: /\.(scss|css)$/,
				use: [MiniCssExtractPlugin.loader, "css-loader", "postcss-loader", "sass-loader"]
			  }
			]
		}		
	},
	{
		output: {
			  path: path.resolve(__dirname, 'assets/'),
			  filename: 'js/admin.js',
		},
		name: 'admin-js',
		entry: ['./assets/js/src/admin.js'],
		mode: 'production',
		module: {
		  rules: [
			{
			  test: /\.js$/,
			  exclude: /node_modules/,
			  use: {
				loader: 'babel-loader',
			  }
			}
		  ]
		}		
	},
	{
		output: {
			  path: path.resolve(__dirname, 'assets/css/'),
			  filename: 'blockeditor1.css',
		},
		name: 'blockeditor-css',
		entry: ['./assets/css/src/blockeditor.scss'],
		mode: 'production',
		plugins: [new MiniCssExtractPlugin({ filename: 'blockeditor.css' })],
		module: {
			rules: [
			  {
				test: /\.(scss|css)$/,
				use: [MiniCssExtractPlugin.loader, "css-loader", "postcss-loader", "sass-loader"]
			  }
			]
		}		
	},
	{
		output: {
			  path: path.resolve(__dirname, 'assets/'),
			  filename: 'js/blockeditor.js',
		},
		name: 'blockeditor-js',
		entry: ['./assets/js/src/blockeditor.js'],
		mode: 'production',
		module: {
		  rules: [
			{
			  test: /\.js$/,
			  exclude: /node_modules/,
			  use: {
				loader: 'babel-loader',
			  }
			}
		  ]
		}		
	},
	{
		output: {
			  path: path.resolve(__dirname, 'assets/css/'),
			  filename: 'blocks1.css',
		},
		name: 'block-css',
		entry: ['./assets/css/src/blocks.scss'],
		mode: 'production',
		plugins: [new MiniCssExtractPlugin({ filename: 'blocks.css' })],
		module: {
			rules: [
			  {
				test: /\.(scss|css)$/,
				use: [MiniCssExtractPlugin.loader, "css-loader", "postcss-loader", "sass-loader"]
			  }
			]
		}		
	},
	{
		output: {
			  path: path.resolve(__dirname, 'assets/'),
			  filename: 'js/blocks.js',
		},
		name: 'blocks-js',
		entry: ['./assets/js/src/blocks.js'],
		mode: 'production',
		module: {
		  rules: [
			{
			  test: /\.js$/,
			  exclude: /node_modules/,
			  use: {
				loader: 'babel-loader',
			  }
			}
		  ]
		}		
	},
	{
		output: {
			  path: path.resolve(__dirname, 'assets/css/'),
			  filename: 'public1.css',
		},
		name: 'public-css',
		entry: ['./assets/css/src/public.scss'],
		mode: 'production',
		plugins: [new MiniCssExtractPlugin({ filename: 'public.css' })],
		module: {
			rules: [
			  {
				test: /\.(scss|css)$/,
				use: [MiniCssExtractPlugin.loader, "css-loader", "postcss-loader", "sass-loader"]
			  }
			]
		}		
	},
	{
		output: {
			  path: path.resolve(__dirname, 'assets/css/'),
			  filename: 'basic1.css',
		},
		name: 'basic-css',
		entry: ['./assets/css/src/public/basic.scss'],
		mode: 'production',
		plugins: [new MiniCssExtractPlugin({ filename: 'basic.css' })],
		module: {
			rules: [
			  {
				test: /\.(scss|css)$/,
				use: [MiniCssExtractPlugin.loader, "css-loader", "postcss-loader", "sass-loader"]
			  }
			]
		}		
	},
	{
		output: {
			  path: path.resolve(__dirname, 'assets/'),
			  filename: 'js/public.js',
		},
		name: 'public-js',
		entry: ['./assets/js/src/public.js'],
		mode: 'production',
		module: {
		  rules: [
			{
			  test: /\.js$/,
			  exclude: /node_modules/,
			  use: {
				loader: 'babel-loader',
			  }
			}
		  ]
		}		
	}
	
];