$(document).ready(function () {
    $("body").on("click", "#new_add_row", function () {
        alert("working of techsheet page 2");
        var rowCount = $("#new_row_table tr").length + 1; // auto increment SL

        // Step 1: Fetch dropdown options via AJAX
        $.ajax({
            url: "get_element_options.php",
            type: "GET",
            success: function (response) {
                // response contains <option> tags from PHP
                var new_row = `
                    <tr>
                        <td>${rowCount}</td>
                        <td class="elementcell">
                            <select class="form-control elementDropdown2" style="font-size:9px;">
                                <option value="">-- Select Element --</option>
                                ${response}
                            </select>

                            <input type="hidden" name="element_sl[]" class="element_sl" />
                            <input type="hidden" name="code[]" class="code hidden_input" />
                            <input type="hidden" name="section[]" class="section hidden_input" />
                            <input type="hidden" name="element[]" class="element hidden_input" />
                        </td>
                        <td><input type="text" class="material form-control clr editable" name="material[]"/></td>
                        <td><input type="text" class="MATERIALDESC form-control clr editable" name="MATERIALDESC[]"/></td>
                        <td><input type="text" class="form-control stampa clr editable" name="stampa_code[]" id="stampa_code"/></td>
                        <td><input type="text" class="form-control position clr editable" name="position[]" id="position"/></td>
                        <td><input type="text" class="form-control finish_type clr editable" name="finish_type[]" id="finish_type"/></td>
                        <td><input type="text" class="form-control input-mini clr editable" name="quantity[]" id="quantity"/></td>
                        <td><input type="text" class="form-control input-mini clr editable" name="base_quantity[]" id="base_quantity"/></td>
                        <td><input type="text" class="form-control input-mini clr editable" name="um[]" id="um"/></td>
                        <td><input type="text" class="form-control input-mini clr editable" name="op_no[]" id="op_no"/></td>
                        <td><input type="text" class="form-control input-mini clr editable" name="grade[]" id="grade"/></td>
                        <td><button type="button" class="btn btn-danger btn-sm remove_row">Remove</button></td>
                    </tr>`;
                
                // Step 2: Append new row to table
                $("#new_row_table").append(new_row);
            },
            error: function (xhr, status, error) {
                alert("Error loading element options: " + error);
            }
        });
    });

    // Remove row
    $("body").on("click", ".remove_row", function () {
        $(this).closest("tr").remove();
    });

    $("body").on("change", ".elementDropdown2", function () {
        alert("Working from bom new field js page");
        var $opt = $(this).find("option:selected");
        var code = $opt.data("code") || "";
        var sl = $opt.data("sl") || "";
        var section = $opt.data("section") || "";
        var element = $opt.val() || "";
        var $row = $(this).closest("tr");
    
        // set hidden inputs for this row
        $row.find(".element_sl").val(sl);
        $row.find(".code").val(code);
        $row.find(".section").val(section);
        $row.find(".element").val(element);
    
        // update the visible SL cell in this row (if you want DB SL shown)
        $row.find(".sl_col").text(sl);
        $row.find("input[type='text'],.hidden_input").each(function () {
            // var baseName = $(this).attr("name").replace("[]", ""); // remove [] if exists
            // $(this).attr("name", baseName + "" + sl);
            // $(this).attr("id", baseName + "" + sl);
    
            var $input = $(this);
            var baseName = $input.attr("name") || "";
            var baseId = $input.attr("id") || "";
    
           // Remove [] if it exists
                baseName = baseName.replace(/\[\]$/, "");
    
            // Remove any numeric suffix
            baseName = baseName.replace(/\d+$/, "");
            baseId = baseId.replace(/\d+$/, "");
    
            // Append the new SL
            $input.attr("name", baseName + sl);
            $input.attr("id", baseId ? baseId + sl : baseName+"_" + sl);           
        });
    
        // optional: console log for debugging
        console.log("Row updated:", { sl: sl, code: code, section: section, element: element });
    });
});

        