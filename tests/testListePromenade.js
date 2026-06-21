module.exports = {
    "test 1 = "  :  function(browser) {
        browser
    .url("http://localhost/projet-promenade/")
            .assert.visible("h2")
            .getText("h2",function(titre) {
                console.log(titre.value);
            })
            .end();
    }
};