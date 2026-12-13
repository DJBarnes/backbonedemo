window.ItemDetailsView = Backbone.View.extend({
  tagName : 'tr',
  className: 'itemDetails',
  initialize : function() {
    this.template = _.template(tpl.get('itemDetails'));
  },
  
  render : function() {
    $(this.el).append(this.template(this.model.toJSON()));
    this.$el.children().children().hide();
    return this.el;
  },
  
  events : {
    'click #save' : 'saveData'
  },
  
  saveData : function() {
    //Wait for the server to accept the changes before closing the details
    this.model.save({
      'name':$('#nameTextbox').val(),
      'quantity':$('#quantityTextbox').val(),
      'description':$('#descriptionTextarea').val()
    }, {
      wait : true,
      success : function() {
        app.navigate("",true);
      }
    });
  }
    
});
