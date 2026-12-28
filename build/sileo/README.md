# Admin notices

The admin's notices use [Sileo](https://sileo.aaryan.design/), the same library as srms-college. `assets/admin.js` loads `assets/sileo.min.js` with the first notice. The web server needs no Node.

After editing this folder, run the following here and include the rebuilt files in `assets/` with your changes.

```sh
npm ci --ignore-scripts
npm run build
```

Sileo normally writes its styles into the page, which the Content-Security-Policy blocks. The build switches that off and copies the styles to `assets/sileo.css`. Changes to its look go in `assets/admin.css`.
