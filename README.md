git init
git config user.name "Andreysuarez"
git config user.email "hamilthonandrey5@gmail.com"

# ignora credenciales y dependencias pesadas
echo vendor/>>.gitignore
echo node_modules/>>.gitignore
echo .env>>.gitignore
echo public/storage>>.gitignore
echo storage/*.key>>.gitignore

git add .
git commit -m "feat: proyecto Laravel + Vue + Inertia con empleados, auth y API salarial"

# conecta con tu repo
git remote add origin https://github.com/Orbett606/laravel-empleados.git
git branch -M main
git push -u origin main
