








//base codes

const copyToClipboardSocialShareDesktop = (button) => {
    const linkToCopy = button.getAttribute("data-link");
    if (linkToCopy) {
        navigator.clipboard
            .writeText(linkToCopy)
            .then(function () {
                const copyToClipboardSocialShareText = document.getElementById(
                    "copyToClipboardSocialShareText",
                );
                copyToClipboardSocialShareText.innerText = "کپی شد !";

                // Revert the text after 5 seconds
                setTimeout(function () {
                    copyToClipboardSocialShareText.innerText = "کپی کردن لینک";
                }, 5000);
            })
            .catch(function (err) {
                console.error("مشکلی در عملیات پیش آمد", err);
            });
    }
};
const copyToClipboardSocialShareMobile = (button) => {
    const linkToCopy = button.getAttribute("data-link");
    console.log(linkToCopy);
    if (linkToCopy) {
        navigator.clipboard
            .writeText(linkToCopy)
            .then(function () {
                const copyToClipboardSocialShareNotifyMobile =
                    document.getElementById(
                        "notify-copied-social-share-link-mobile",
                    );
                copyToClipboardSocialShareNotifyMobile.classList.remove("hidden");

                // Revert the text after 5 seconds
                setTimeout(function () {
                    copyToClipboardSocialShareNotifyMobile.classList.add("hidden");
                }, 5000);
            })
            .catch(function (err) {
                console.error("مشکلی در عملیات پیش آمد", err);
            });
    }
};

// Define a function to handle the toggling of content and buttons
function toggleContent(container, button) {
    if (container.offsetHeight !== 500) {
        button.remove();
    }

    button.addEventListener("click", () => {
        if (container.classList.contains("max-h-[500px]")) {
            container.classList.remove("max-h-[500px]");
            button.innerHTML =
                'بستن <svg class="w-5 h-5"><use xlink:href="#chevron-left"/></svg>';
        } else {
            container.classList.add("max-h-[500px]");
            button.innerHTML =
                'مشاهده بیشتر <svg class="w-5 h-5"><use xlink:href="#chevron-left"/></svg>';
        }
    });
}

// Find and toggle the description content
const descriptionContainer = document.getElementById(
    "descriptionContainer",
);
const toggleDescriptionButton = document.getElementById(
    "toggleDescriptionButton",
);
const descriptionButtonMobile = document.getElementById(
    "descriptionButtonMobile",
);
if (descriptionContainer.offsetHeight !== 500) {
    descriptionButtonMobile.remove();
}
toggleContent(descriptionContainer, toggleDescriptionButton);

// Find and toggle the specs content
const specsContainer = document.getElementById("specsContainer");
const toggleSpecsButton = document.getElementById("toggleSpecsButton");
const specsButtonMobile = document.getElementById("specsButtonMobile");
if (specsContainer.offsetHeight !== 500) {
    specsButtonMobile.remove();
}
toggleContent(specsContainer, toggleSpecsButton);

// Find and toggle the comments content
const commentsContainer = document.getElementById("commentsContainer");
const toggleCommentsButton = document.getElementById(
    "toggleCommentsButton",
);
toggleContent(commentsContainer, toggleCommentsButton);

//base codes