<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Basic Computatin</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    
    rel="stylesheet"
  />
</head>
<body>

  <div class="container py-5">
    <h2 class="mb-4">Basic Calculator</h2>
    <form id="calcForm">
      <div class="mb-3">
        <label for="num1" class="form-label">Number 1</label>
        <input type="number" class="form-control" id="num1" required />
      </div>
      <div class="mb-3">
        <label for="num2" class="form-label">Number 2</label>
        <input type="number" class="form-control" id="num2" required />
      </div>
      <button type="submit" class="btn btn-primary">Calculate</button>
    </form>

    <div class="mt-4" id="results"></div>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.4.1/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const form = document.getElementById("calcForm");
    const resultsDiv = document.getElementById("results");

    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const num1 = parseFloat(document.getElementById("num1").value);
      const num2 = parseFloat(document.getElementById("num2").value);

      const sum = num1 + num2;
      const diff = num1 - num2;
      const product = num1 * num2;
      const quotient = num2 !== 0 ? (num1 / num2).toFixed(2) : "undefined (division by zero)";

      // Conditional messages based on sum
      let sumMsg = "";
      let sumClass = "";
      if (sum > 10) {
        sumMsg = `Sum (${sum})`;
        sumClass = "alert-success";
      } else {
        sumMsg = `Sum (${sum}) is 10 or less.`;
        sumClass = "alert-warning";
      }

      // Conditional messages based on difference
      let diffMsg = "";
      let diffClass = "";
      if (diff < 0) {
        diffMsg = `Difference (${diff}) is negative.`;
        diffClass = "alert-danger";
      } else {
        diffMsg = `Difference (${diff}) is zero or positive.`;
        diffClass = "alert-info";
      }

      // Product message (just info)
      const productMsg = `Product: ${product}`;

      // Quotient message (handle division by zero)
      const quotientMsg = `Quotient: ${quotient}`;

      // Render all results with Bootstrap alert styles
      resultsDiv.innerHTML = `
        <div class="alert ${sumClass}" role="alert">${sumMsg}</div>
        <div class="alert ${diffClass}" role="alert">${diffMsg}</div>
        <div class="alert alert-secondary" role="alert">${productMsg}</div>
        <div class="alert alert-dark" role="alert">${quotientMsg}</div>
      `;
    });
  </script>
</body>
</html>