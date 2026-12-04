(function ($) {
    "use strict";
    $(document).ready(function () {
        function openImageManager(onSelect) {
            var fileManagerUrl = new URL(
                "/laravel-filemanager?type=image",
                window.location.origin
            );
            var fileManager = window.open(
                fileManagerUrl.toString(),
                "FileManager",
                "width=900,height=600"
            );

            if (!fileManager) {
                return;
            }

            window.SetUrl = function (items) {
                var image = items.find(function (item) {
                    return item.is_image;
                });

                if (image) {
                    onSelect(image);
                }
            };
        }

        tinymce.init({
            selector: ".summernote",
            plugins:
                "anchor autolink charmap code image link lists searchreplace wordcount ",
            toolbar:
                "undo redo | blocks | bold italic underline strikethrough | link image browseimages mergetags | code | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | removeformat",
            tinycomments_mode: "embedded",
            tinycomments_author: "Author name",
            menubar: false,
            setup: function (editor) {
                editor.ui.registry.addButton("browseimages", {
                    text: "Browse images",
                    onAction: function () {
                        openImageManager(function (image) {
                            var imageElement = editor.dom.create("img", {
                                src: image.url,
                                alt: image.name,
                            });
                            editor.insertContent(
                                editor.dom.getOuterHTML(imageElement)
                            );
                        });
                    },
                });
            },
            file_picker_types: "image",
            file_picker_callback: function (callback, value, meta) {
                if (meta.filetype !== "image") {
                    return;
                }

                openImageManager(function (image) {
                    callback(image.url, {
                        alt: image.name,
                        title: image.name,
                    });
                });
            },
            mergetags_list: [
                {
                    value: "First.Name",
                    title: "First Name",
                },
                {
                    value: "Email",
                    title: "Email",
                },
            ],
        });
        $(".select2").select2();
        $(".sub_cat_one").select2();
        $(".tags").tagify();
        $(".datetimepicker_mask").datetimepicker({
            format: "Y-m-d H:i",
        });

        $(".custom-icon-picker").iconpicker({
            templates: {
                popover:
                    '<div class="iconpicker-popover popover"><div class="arrow"></div>' +
                    '<div class="popover-title"></div><div class="popover-content"></div></div>',
                footer: '<div class="popover-footer"></div>',
                buttons:
                    '<button class="iconpicker-btn iconpicker-btn-cancel btn btn-default btn-sm">Cancel</button>' +
                    ' <button class="iconpicker-btn iconpicker-btn-accept btn btn-primary btn-sm">Accept</button>',
                search: '<input type="search" class="form-control iconpicker-search" placeholder="Type to filter" />',
                iconpicker:
                    '<div class="iconpicker"><div class="iconpicker-items"></div></div>',
                iconpickerItem:
                    '<a role="button" href="javascript:;" class="iconpicker-item"><i></i></a>',
            },
        });
        $(".datepicker").datepicker({
            format: "yyyy-mm-dd",
            startDate: "-Infinity",
        });
        $(".clockpicker").clockpicker();

        /* Admin menu search method start */
        const inputSelector = "#search_menu";
        const listSelector = "#admin_menu_list";
        const notFoundSelector = ".not-found-message";

        function filterMenuList() {
            const query = $(inputSelector).val().toLowerCase();
            let hasResults = false;

            $(listSelector + " a").each(function () {
                const areaName = $(this).text().toLowerCase();
                const shouldShow = areaName.includes(query);
                $(this).toggleClass("d-none", !shouldShow);
                if (shouldShow) {
                    hasResults = true;
                }
            });

            // Show or hide the "Not Found" message based on search results
            if (hasResults) {
                $(notFoundSelector).addClass("d-none");
            } else {
                $(notFoundSelector).removeClass("d-none");
            }
        }
        $(inputSelector).on("input focus", function () {
            filterMenuList();
            $(listSelector).removeClass("d-none");
        });

        $(document).on("click", function (e) {
            if (
                !$(e.target).closest(inputSelector).length &&
                !$(e.target).closest(listSelector).length
            ) {
                $(listSelector).addClass("d-none");
            }
        });

        $(document).on("click", ".search-menu-item", function (e) {
            const activeTab = $(this).attr("data-active-tab");
            if (activeTab) {
                localStorage.setItem("activeTab", activeTab);
            }
        });
        /* Admin menu search method end */
    });

    $("#setLanguageHeader").on("change", function (e) {
        $(this).trigger("submit");
    });

    $(".change-currency").on("change", function (e) {
        $(".set-currency-header").submit();
    });

    // Nice select
    $(".select_js").niceSelect();
})(jQuery);

// Admin sidebar menu search
(function () {
    function initializeSidebarSearch() {
        const searchInput = document.querySelector(
            ".admin-sidebar-menu-search-input",
        );
        const menu = document.querySelector(".sidebar-menu");
        const emptyMessage = document.querySelector(
            ".admin-sidebar-menu-search-empty",
        );

        if (!searchInput || !menu || !emptyMessage) {
            return;
        }

        function showDescendants(item) {
            item.hidden = false;
            Array.from(item.children).forEach(function (child) {
                if (child.tagName === "UL") {
                    Array.from(child.children).forEach(showDescendants);
                }
            });
        }

        function filterMenuItem(item, query) {
            const links = Array.from(item.children).filter(function (child) {
                return child.tagName === "A";
            });
            const childItems = Array.from(item.children)
                .filter(function (child) {
                    return child.tagName === "UL";
                })
                .flatMap(function (list) {
                    return Array.from(list.children).filter(function (child) {
                        return child.tagName === "LI";
                    });
                });
            const matches = links.some(function (link) {
                return link.textContent.toLowerCase().includes(query);
            });

            if (matches) {
                childItems.forEach(showDescendants);
                item.hidden = false;
                return true;
            }

            const hasMatchingChild = childItems.reduce(function (hasMatch, child) {
                return filterMenuItem(child, query) || hasMatch;
            }, false);
            item.hidden = !hasMatchingChild;
            return hasMatchingChild;
        }

        function filterMenu() {
            const query = searchInput.value.trim().toLowerCase();
            const items = Array.from(menu.children).filter(function (item) {
                return item.tagName === "LI";
            });
            const groups = [];
            let currentGroup = null;

            items.forEach(function (item) {
                if (item.classList.contains("menu-header")) {
                    currentGroup = { header: item, items: [] };
                    groups.push(currentGroup);
                } else if (currentGroup) {
                    currentGroup.items.push(item);
                } else {
                    groups.push({ header: null, items: [item] });
                }
            });

            let hasResults = false;
            groups.forEach(function (group) {
                let groupHasResults = false;
                group.items.forEach(function (item) {
                    if (!query) {
                        showDescendants(item);
                        groupHasResults = true;
                    } else {
                        groupHasResults =
                            filterMenuItem(item, query) || groupHasResults;
                    }
                });

                if (group.header) {
                    group.header.hidden = Boolean(query) && !groupHasResults;
                }
                hasResults = groupHasResults || hasResults;
            });

            emptyMessage.classList.toggle("d-none", !query || hasResults);
        }

        searchInput.addEventListener("input", filterMenu);
        searchInput.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                searchInput.value = "";
                filterMenu();
            }
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initializeSidebarSearch);
    } else {
        initializeSidebarSearch();
    }
})();

// addon side menu hide and show
document.addEventListener("DOMContentLoaded", function () {
    const addonMenu = document.querySelector(".addon_menu");
    const addonSideMenu = document.querySelector("#addon_sidemenu");
    if (addonMenu && addonSideMenu) {
        if (addonMenu.querySelectorAll("li").length === 0) {
            addonSideMenu.style.display = "none";
        }
    }
});
// auto active addon menu when li have class active
document.addEventListener('DOMContentLoaded', () => {
    const addonMenu = document.querySelector('.addon_menu');
    const addonSidemenu = document.getElementById('addon_sidemenu');
    if (addonMenu && addonMenu.querySelector('li.active')) {
        addonSidemenu.classList.add('active', 'show');
    }
});