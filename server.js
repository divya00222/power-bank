import express from 'express';
import path from 'path';
import fs from 'fs';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const app = express();
const port = 3000;

app.get('*', (req, res) => {
    res.send(`
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>PHP Project - PowerEarn</title>
        <style>
            body { font-family: 'Inter', sans-serif; background-color: #061A4A; color: #fff; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; text-align: center; }
            .container { background-color: #03143D; padding: 40px; border-radius: 12px; max-width: 600px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
            h1 { color: #2E7BFF; }
            p { color: #DCE5F4; line-height: 1.6; }
            .btn { display: inline-block; padding: 12px 24px; background-color: #1257D6; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; margin-top: 20px; transition: background 0.3s; }
            .btn:hover { background-color: #2E7BFF; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>PHP Project Generated</h1>
            <p>The <strong>PowerEarn</strong> platform has been successfully generated using PHP 8+ and MySQL 8+, exactly as requested.</p>
            <p>This AI Studio preview environment runs Node.js and does not support executing PHP scripts or running MySQL databases natively.</p>
            <p>To run this project, please <strong>export the project</strong> (using the menu) as a ZIP file or to GitHub, and deploy it to a standard PHP/cPanel hosting environment.</p>
        </div>
    </body>
    </html>
    `);
});

app.listen(port, '0.0.0.0', () => {
    console.log("Notice server running at http://localhost:" + port);
});
